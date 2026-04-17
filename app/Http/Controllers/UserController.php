<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\UserRequest; 
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel; 
use App\Exports\UserExport;         

class UserController extends Controller
{
    /**
     * 1. 用户列表 (支持分页和状态筛选)
     * Link: GET /users
     */
    public function index(Request $request)
    {
        $query = User::query();

        // 实现状态筛选
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 实现分页 (每页 10 条数据)
        $users = $query->orderBy('id', 'asc')->paginate(10);

        return view('users.index', compact('users'));
    }

    /**
     * 2. 显示添加用户页面
     * Link: GET /users/create
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * 3. 执行保存新用户
     * Link: POST /users
     */
    public function store(UserRequest $request)
    {
        // 自动调用 UserRequest 进行验证
        $validated = $request->validated();
        
        // 密码加密处理
        if (isset($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        }

        User::create($validated);

        return redirect()->route('users.index')->with('success', '用户创建成功！');
    }

    /**
     * 4. 显示用户详情 (API 或 查看页)
     * Link: GET /users/{user}
     */
    public function show(User $user)
    {
        return view('users.show', compact('user'));
    }

    /**
     * 5. 显示编辑用户页面
     * Link: GET /users/{user}/edit
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * 6. 执行更新用户信息
     * Link: PUT/PATCH /users/{user}
     */
    public function update(UserRequest $request, User $user)
    {
        $validated = $request->validated();

        // 如果填了密码则加密，没填则不更新密码字段
        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']); 
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', '用户资料已更新！');
    }

    /**
     * 7. 彻底删除单个用户 (从数据库抹除)
     * Link: DELETE /users/{user}
     */
    public function destroy(User $user)
    {
        // 彻底从数据库删除该行记录
        $user->delete(); 

        return redirect()->route('users.index')->with('success', '用户已从数据库永久删除。');
    }

    /**
     * 8. 批量彻底删除 (从数据库抹除)
     * Link: POST /users/mass-delete
     */
    public function massDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        
        if (!empty($ids)) {
            // 直接执行数据库物理删除
            User::whereIn('id', $ids)->delete();
            
            return response()->json([
                'success' => true, 
                'message' => '选中的用户已彻底从数据库抹除。'
            ]);
        }

        return response()->json([
            'success' => false, 
            'message' => '未选择任何用户。'
        ], 400);
    }

    /**
     * 9. 导出 Excel (Link 到独立的 UsersExport 类)
     * Link: GET /users/export
     */
    public function export()
    {
        return Excel::download(new UserExport, 'user_list.xlsx');
    }
}