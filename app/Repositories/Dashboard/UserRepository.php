<?php

namespace App\Repositories\Dashboard;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    public function getUsers(?string $keyword = null, ?string $status = null): LengthAwarePaginator
    {
        return User::query()
            ->with(['country', 'governorate', 'city'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->where(function ($query) use ($keyword) {
                    $query->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%");
                });
            })
            ->when($status !== null && $status !== '', fn ($query) => $query->where('is_active', (bool) $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    public function getUser(User $user): User
    {
        return $user->load(['country', 'governorate', 'city']);
    }

    public function create(array $data): User
    {
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        return User::create($data);
    }

    public function changeStatus(User $user, bool $status): User
    {
        $user->update(['is_active' => $status]);

        return $user->fresh();
    }

    public function delete(User $user): bool
    {
        return (bool) $user->delete();
    }
}
