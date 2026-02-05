<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class UsersImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            $username = $row['username'] ?? null;
            if (!$username) continue;

            $user = DB::table('user')->where('username', $username)->first();
            if ($user) {
                // Update logic
                // 1. Update Level
                $levelName = $row['level'] ?? null;
                if ($levelName) {
                    $level = DB::table('level')->where('levelname', $levelName)->first();
                    if ($level) {
                        DB::table('user')->where('userid', $user->userid)->update(['levelid' => $level->levelid]);
                    }
                }

                // 2. Update Email/Phone in Buyer/Employer
                $isEmployer = DB::table('employer')->where('userid', $user->userid)->exists();
                $isBuyer = DB::table('buyer')->where('userid', $user->userid)->exists();
                
                $email = $row['email'] ?? null;
                $phone = $row['phone_number'] ?? null;
                $roleName = $row['role'] ?? null;

                if ($isEmployer) {
                    $updates = [];
                    if ($email) $updates['email'] = $email;
                    if ($phone) $updates['phonenumber'] = $phone;
                    
                    if ($roleName) {
                        $role = DB::table('role')->where('rolename', $roleName)->first();
                        if ($role) {
                            $updates['roleid'] = $role->roleid;
                        }
                    }
                    
                    if (!empty($updates)) {
                        DB::table('employer')->where('userid', $user->userid)->update($updates);
                    }
                } elseif ($isBuyer) {
                     $updates = [];
                    if ($email) $updates['email'] = $email;
                    if ($phone) $updates['phonenumber'] = $phone;
                    
                    if (!empty($updates)) {
                        DB::table('buyer')->where('userid', $user->userid)->update($updates);
                    }
                }
            }
        }
    }
}
