<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_booster_at' => 'datetime',
            'booster_stock_at' => 'datetime',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        $initials = Str::initials($this->name, true);

        return Str::length($initials) > 1
            ? Str::substr($initials, 0, 1).Str::substr($initials, -1)
            : $initials;
    }
    public function cards()
    {
        return $this->belongsToMany(Card::class, 'user_cards', 'user_id', 'card_id')
            ->withPivot('quantity');
    }

    public function isMember(): bool
    {
        return in_array($this->role, ['member', 'validator', 'dev']);
    }

    public function isValidator(): bool
    {
        return $this->role === 'validator';
    }

    public function isDev(): bool
    {
        return $this->role === 'dev';
    }

    public function canValidate(): bool
    {
        return in_array($this->role, ['validator', 'dev']);
    }

    public function refreshBoosterStock(): void
    {
        $max = config('booster.stock_max');
        $periode = config('booster.cooldown_hours') * 3600;

        if (! $this->booster_stock_at) {
            $this->forceFill([
                'booster_stock' => max($this->booster_stock, 1),
                'booster_stock_at' => now(),
            ])->save();
            return;
        }

        if ($this->booster_stock >= $max) {
            $this->forceFill(['booster_stock_at' => now()])->save();
            return;
        }

        $periodes = intdiv(now()->timestamp - $this->booster_stock_at->timestamp, $periode);

        if ($periodes < 1) {
            return;
        }

        $stock = $this->booster_stock + min($periodes, $max - $this->booster_stock);

        $this->forceFill([
            'booster_stock' => $stock,
            'booster_stock_at' => $stock >= $max
                ? now()
                : $this->booster_stock_at->copy()->addSeconds($periodes * $periode),
        ])->save();
    }

    public function nextBoosterAt(): ?\Carbon\CarbonInterface
    {
        if ($this->booster_stock >= config('booster.stock_max')) {
            return null;
        }

        return ($this->booster_stock_at ?? now())
            ->copy()
            ->addHours(config('booster.cooldown_hours'));
    }
}
