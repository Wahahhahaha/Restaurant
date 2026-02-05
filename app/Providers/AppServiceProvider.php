<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Illuminate\Auth\Events\Login;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Activitylog\Models\Activity;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Activity::saving(function (Activity $activity) {
            $ip = request()->ip();
            $location = $this->getLocationFromIP($ip);
            
            // Capture lat/long from request (input, cookie, or raw cookie)
            $lat = request()->get('lat') ?? request()->get('latitude') ?? request()->cookie('user_lat') ?? $_COOKIE['user_lat'] ?? null;
            $long = request()->get('long') ?? request()->get('longitude') ?? request()->cookie('user_long') ?? $_COOKIE['user_long'] ?? null;

            $extraProperties = [
                'ip' => $ip,
                'location' => $location
            ];

            if ($lat && $long) {
                $extraProperties['lat'] = $lat;
                $extraProperties['long'] = $long;
            }
            
            $activity->properties = $activity->properties
                ? $activity->properties->merge($extraProperties)
                : collect($extraProperties);
        });

        Activity::created(function (Activity $activity) {
            $webhookUrl = config('services.discord.webhook_url');
            if (!$webhookUrl) {
                return;
            }

            // Check if activity is edit or delete
            $description = strtolower($activity->description);
            $isEditOrDelete = str_contains($description, 'updated') || 
                              str_contains($description, 'deleted') || 
                              str_contains($description, 'changed') || 
                              str_contains($description, 'removed') ||
                              str_contains($description, 'edit') ||
                              str_contains($description, 'hapus');

            if ($isEditOrDelete) {
                try {
                    Http::post($webhookUrl, [
                        'content' => "🚨 **Activity Notification**",
                        'embeds' => [
                            [
                                'title' => "Activity Log: " . ucfirst($activity->log_name),
                                'description' => $activity->description,
                                'color' => str_contains($description, 'deleted') || str_contains($description, 'removed') ? 15158332 : 3066993, // Red for delete, Green for update
                                'fields' => [
                                    [
                                        'name' => 'Causer',
                                        'value' => $activity->causer ? $activity->causer->username : 'System',
                                        'inline' => true
                                    ],
                                    [
                                        'name' => 'IP Address',
                                        'value' => $activity->getExtraProperty('ip') ?? 'Unknown',
                                        'inline' => true
                                    ],
                                    [
                                        'name' => 'Time',
                                        'value' => $activity->created_at->format('Y-m-d H:i:s'),
                                        'inline' => true
                                    ]
                                ],
                                'footer' => [
                                    'text' => 'Resto App System'
                                ]
                            ]
                        ]
                    ]);
                } catch (\Exception $e) {
                    // Fail silently or log error
                    \Illuminate\Support\Facades\Log::error("Failed to send Discord notification: " . $e->getMessage());
                }
            }
        });

        Event::listen(Login::class, function ($event) {
            $user = $event->user;

            if ($user->employer && $user->employer->roleid) {

                app(PermissionRegistrar::class)->forgetCachedPermissions();

                $role = Role::find($user->employer->roleid);

                if ($role) {
                    $user->syncRoles([$role->name]);
                }
            }
        });
    }

    /**
     * Get location from IP address using ip-api.com service
     * Returns format: "City, Region, Country" or "Unknown"
     */
    private function getLocationFromIP(string $ip): string
    {
        // Skip local IPs
        if ($ip === '127.0.0.1' || $ip === '::1' || str_starts_with($ip, '192.168.') || str_starts_with($ip, '10.')) {
            return 'Local';
        }

        try {
            // Using ip-api.com (free tier: 45 req/min, no API key needed)
            $response = Http::timeout(2)->get("http://ip-api.com/json/{$ip}", [
                'fields' => 'status,message,country,regionName,city'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['status'] === 'success') {
                    $parts = array_filter([
                        $data['city'] ?? null,
                        $data['regionName'] ?? null,
                        $data['country'] ?? null
                    ]);
                    
                    return $parts ? implode(', ', $parts) : 'Unknown';
                }
            }
        } catch (\Exception $e) {
            // If service fails, just return IP
        }

        return 'Unknown';
    }
}
