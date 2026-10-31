<?php

namespace App\Services\Dashboard;

use App\Models\User;
use App\Repositories\Dashboard\UserRepository;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function __construct(private UserRepository $userRepository)
    {
    }

    public function getUsers(?string $keyword = null, ?string $status = null)
    {
        return $this->userRepository->getUsers($keyword, $status);
    }

    public function getUser(User $user): User
    {
        return $this->userRepository->getUser($user);
    }

    public function create(array $data): User
    {
        return DB::transaction(fn () => $this->userRepository->create($data));
    }

    public function changeStatus(User $user, bool $status): User
    {
        return DB::transaction(fn () => $this->userRepository->changeStatus($user, $status));
    }

    public function delete(User $user): bool
    {
        return DB::transaction(fn () => $this->userRepository->delete($user));
    }
}
