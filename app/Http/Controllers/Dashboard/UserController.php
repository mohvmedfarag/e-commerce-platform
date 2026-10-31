<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\Country;
use App\Models\User;
use App\Services\Dashboard\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(private UserService $userService)
    {
        $this->middleware('can:users');
    }

    public function index(Request $request)
    {
        return view('dashboard.users.index', [
            'users' => $this->userService->getUsers(
                $request->string('keyword')->trim()->toString() ?: null,
                $request->input('status')
            ),
        ]);
    }

    public function create()
    {
        return view('dashboard.users.create', [
            'countries' => Country::with('governorates.cities')->get(),
        ]);
    }

    public function store(UserRequest $request)
    {
        $user = $this->userService->create($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => __('dashboard.success_msg'),
                'user' => $user->load(['country', 'governorate', 'city']),
            ], 201);
        }

        return redirect()->route('dashboard.users.index')->with('success', __('dashboard.success_msg'));
    }

    public function show(User $user)
    {
        return view('dashboard.users.show', ['user' => $this->userService->getUser($user)]);
    }

    public function destroy(User $user)
    {
        $this->userService->delete($user);

        return redirect()->route('dashboard.users.index')->with('success', __('dashboard.success_msg'));
    }

    public function changeStatus(User $user)
    {
        $user = $this->userService->changeStatus($user, ! $user->is_active);

        return response()->json([
            'status' => true,
            'message' => __('dashboard.success_msg'),
            'user' => $user,
        ]);
    }
}
