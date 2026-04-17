<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    /**
     * 允许所有人进行此请求验证（测试环境建议设为 true）
     */
    public function authorize(): bool
    {
        return true; 
    }

    /**
     * 定义验证规则
     */
    public function rules(): array
    {
        // 获取当前路由中的用户 ID，用于更新时排除自身唯一性检查
        $userId = $this->route('user'); 

        return [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                // 确保 email 唯一，如果是更新操作，排除当前用户 ID
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'phone_number' => [
                'required',
                'string',
                // 确保手机号唯一，如果是更新操作，排除当前用户 ID
                Rule::unique('users', 'phone_number')->ignore($userId),
            ],
            // 创建时密码必填，更新时可选
            'password' => $this->isMethod('post') ? 'required|min:6' : 'nullable|min:6',
            'status' => 'required|in:active,inactive',
        ];
    }

    /**
     * 自定义错误提示消息（可选，能加分）
     */
    public function messages(): array
    {
        return [
            'email.unique' => '该邮箱已被注册。',
            'phone_number.unique' => '该电话号码已存在。',
            'status.in' => '状态必须是 active 或 inactive。',
        ];
    }
}