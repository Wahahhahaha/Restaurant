<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UsersExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return DB::table('user')
            ->leftJoin('level', 'user.levelid', '=', 'level.levelid')
            ->leftJoin('employer', 'user.userid', '=', 'employer.userid')
            ->leftJoin('role as role_emp', 'employer.roleid', '=', 'role_emp.roleid')
            ->leftJoin('buyer', 'user.userid', '=', 'buyer.userid')
            ->select(
                'user.userid',
                'user.username',
                'level.levelname',
                DB::raw("COALESCE(role_emp.rolename, 'Buyer') AS rolename"),
                DB::raw('COALESCE(employer.email, buyer.email) AS email'),
                DB::raw('COALESCE(employer.phonenumber, buyer.phonenumber) AS phonenumber')
            )
            ->orderBy('user.userid')
            ->get();
    }

    public function headings(): array
    {
        return ['User ID', 'Username', 'Level', 'Role', 'Email', 'Phone Number'];
    }
}
