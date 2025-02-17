<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\FilterUsersRequest;
use App\Http\Resources\Users\UserResource;
use App\Http\Resources\Users\UserResourceCollection;
use App\Models\User;
use App\Services\Users\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(public readonly UserService $service)
    {
    }

    public function index(FilterUsersRequest $request): UserResourceCollection
    {
        return new UserResourceCollection(
            $this->service->all(
                limit: $request->validated('limit', config('app.default_pagination')),
                search: $request->validated('search')
            )
        );
    }

    public function subscribe(User $user): UserResource
    {
        $user = $this->service
            ->subscribe($user, \request()->user('sanctum')->id);

        return UserResource::make($user);
    }
}
