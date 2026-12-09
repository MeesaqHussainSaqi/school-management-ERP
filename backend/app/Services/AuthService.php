<?php
namespace App\Services;

use App\Http\Resources\StaffMapping\StaffCampusMappingResource;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use App\Repositories\User\UserRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthService extends BaseService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}
    public function login(array $data)
    {
        $user = User::where('personal_email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return [
                'message' => 'Invalid credentials',
                'code' => 401,
                'status' => 'failed'
            ];
        }

        $userCampusMapping = $user->staffSchoolMapping()->with(['school','campus','designation'])->get();
        // Log::info("User Campus Mappings: " . json_encode(
        //     $userCampusMapping,
        //     JSON_PRETTY_PRINT
        // ));
        // If only one campus, issue token immediately
        if ($userCampusMapping->count() === 1) {
            $token = $user->createToken('api-token', ['campus_id'=> $userCampusMapping->first()->campus_id])->plainTextToken;

            return [
                'values' => [
                    'user' => new UserResource($user),
                    'mappings' => $userCampusMapping,
                ],
                'token' => $token,          
                'token_type' => 'Bearer',
                'requires_campus_selection' => false,
                'code' => 200,
                'status' => 'success',
            ];
        }

        // Multiple campuses — return a temp token or just campuses list
        // Frontend must call /select-campus next
        $tempToken = $user->createToken('temp-token', ['select-campus'])->plainTextToken;

        return [
            // 'user' => new UserResource($user),
            'values' => [
                'user' => new UserResource($user),
                'mappings' => [],
            ],
            'temp_token' => $tempToken,
            'requires_campus_selection' => true,
            'code' => 200,
            'status' => 'success',
        ];
    }
    public function regenrateToken(?int $campusId)
    {
        /** @var \App\Models\User|\Laravel\Sanctum\HasApiTokens $user */
        $user = Auth::user();
        if (!$user) {
            return [
                'message' => 'Unauthenticated',
                'code' => 401,
                'status'=> 'failed'
            ];
        }

        // Revoke only current token
        $user->currentAccessToken()->delete();

        // Issue new token with campus scope if campusId is provided
        $scopes = $campusId ? ['campus_id' => $campusId] : [];
        $newToken = $user->createToken('api-token', $scopes)->plainTextToken;

        return [
            'message' => 'Token regenerated successfully',
            'token' => $newToken,
            'token_type' => 'Bearer',
            'code' => 200,
            'status'=> 'success'
        ];
    }
    public function logout()
    {
        /** @var \App\Models\User|\Laravel\Sanctum\HasApiTokens $user */
        $user = Auth::user();
        if (!$user) {
            return [
                'message' => 'Unauthenticated',
                'code' => 401,
                'status'=> 'failed'
            ];
        }

        // Revoke only the current access token
        /** @var \Laravel\Sanctum\PersonalAccessToken|null $currentToken */
        $currentToken = $user->currentAccessToken();
        if ($currentToken) {
            
            $currentToken->delete();
        }

        return [
            'message' => 'Logged out successfully',
            'code' => 200,
            'status'=> 'success'
        ];
    }
}