<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreUserRequest;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->orderByDesc('id');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->input('role'), [User::ROLE_BUYER, User::ROLE_EMPLOYEE, User::ROLE_ADMIN], true)) {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('status') && in_array($request->input('status'), [User::STATUS_ACTIVE, User::STATUS_LOCKED], true)) {
            $query->where('status', $request->input('status'));
        }

        $users = $query->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(StoreUserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = new User([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'phone' => isset($validated['phone']) && trim((string) $validated['phone']) !== '' ? trim((string) $validated['phone']) : null,
            'address' => isset($validated['address']) && trim((string) $validated['address']) !== '' ? trim((string) $validated['address']) : null,
            'password' => Hash::make($validated['password']),
        ]);

        // Gán trực tiếp role & status ở backend, giữ nguyên bảo vệ mass-assignment trên User.
        $user->role = $validated['role'];
        $user->status = $validated['status'];
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Đã tạo tài khoản {$user->roleLabel()} thành công.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $actingAdmin = $request->user();

        if ($actingAdmin && $actingAdmin->id === $user->id) {
            if ($validated['role'] !== User::ROLE_ADMIN) {
                throw ValidationException::withMessages([
                    'role' => 'Bạn không thể tự hạ vai trò quản trị của chính mình.',
                ]);
            }

            if ($validated['status'] !== User::STATUS_ACTIVE) {
                throw ValidationException::withMessages([
                    'status' => 'Bạn không thể tự khóa tài khoản của chính mình.',
                ]);
            }
        }

        $user->name = trim($validated['name']);
        $user->email = strtolower(trim($validated['email']));
        $user->phone = isset($validated['phone']) && trim((string) $validated['phone']) !== '' ? trim((string) $validated['phone']) : null;
        $user->address = isset($validated['address']) && trim((string) $validated['address']) !== '' ? trim((string) $validated['address']) : null;

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->role = $validated['role'];
        $user->status = $validated['status'];
        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Cập nhật tài khoản thành công.');
    }

    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->id === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Bạn không thể tự khóa tài khoản của chính mình.');
        }

        $newStatus = $user->isActive() ? User::STATUS_LOCKED : User::STATUS_ACTIVE;
        $user->status = $newStatus;
        $user->save();

        $message = $newStatus === User::STATUS_LOCKED
            ? "Đã khóa tài khoản {$user->email}."
            : "Đã mở khóa tài khoản {$user->email}.";

        return redirect()
            ->route('admin.users.index')
            ->with('success', $message);
    }
}
