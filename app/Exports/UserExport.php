<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // 👈 增加表头支持

class UserExport implements FromCollection, WithHeadings
{
    /**
    * 返回要导出的数据集合
    */
    public function collection()
    {
        // 导出必要的列
        return User::select('id', 'name', 'email', 'phone_number', 'status', 'created_at')->get();
    }

    /**
    * 设置 Excel 的表头
    */
    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Email',
            'Phone Number',
            'Status',
            'Created At',
        ];
    }
}