<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\Notification;
use App\Models\User;

class BadgeService
{
    // reputation thresholds for each tier
    const THRESHOLDS = [
        'bronze' => ['min' => 100,  'max' => 499,  'icon' => '🥉', 'color' => 'amber',  'name' => 'Bronze Scholar'],
        'silver' => ['min' => 500,  'max' => 999,  'icon' => '🥈', 'color' => 'slate',  'name' => 'Silver Scholar'],
        'gold'   => ['min' => 1000, 'max' => null,  'icon' => '🥇', 'color' => 'yellow', 'name' => 'Gold Scholar'],
    ];

    // call this after any reputation change — awards new badges if thresholds are crossed
    public function checkAndAward(User $user): void
    {
        $rep = $user->fresh()->reputation ?? 0;

        foreach (self::THRESHOLDS as $slug => $tier) {
            if ($rep < $tier['min']) continue;
            if ($tier['max'] !== null && $rep >= $tier['max']) continue;

            // look up or seed the badge record
            $badge = Badge::firstOrCreate(
                ['name' => $tier['name']],
                [
                    'description' => "Earned by reaching {$tier['min']} reputation points.",
                    'icon'        => $tier['icon'],
                    'color'       => $tier['color'],
                    'criteria'    => "reputation >= {$tier['min']}",
                ]
            );

            // only award it once per user
            if (!$user->badges()->where('badge_id', $badge->id)->exists()) {
                $user->badges()->attach($badge->id, ['earned_at' => now()]);

                Notification::notify($user, 'badge_earned', [
                    'message' => "You earned the \"{$badge->name}\" badge {$badge->icon}",
                    'link'    => "/u/{$user->username}",
                ]);
            }

            // once we find the matching tier we're done
            break;
        }
    }
}
