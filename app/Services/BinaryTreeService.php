<?php

namespace App\Services;

use App\Models\DynamicCompression;
use App\Models\User;

class BinaryTreeService
{
    /**
     * Build the binary tree for a given user with specified depth.
     *
     * @param string $username
     * @param int $depth
     * @return array
     */
    public static function binaryBuilder($username, $depth = 3)
    {
        $downlinesTree = [];
        
        // Initialize the root user and main structure
        $rootUser = User::where('username', $username)->with('userExtra')->first();
        $downlinesData = ['root' => $rootUser];
        
        // Collect all downlines up to the specified depth
        for ($level = 1; $level <= $depth; $level++) {
            $downlines = User::userDownlinersPlacement($username, $level, 14);
            $downlineUsernames = $downlines['user'];
            
            // Fetch all users in one query to minimize database calls
            $downlineUsers = User::whereIn('username', $downlineUsernames)
                                ->with('userExtra')
                                ->get()
                                ->keyBy('username');

            foreach ($downlineUsernames as $userKey) {
                $user = $downlineUsers->get($userKey);
                if ($user) {
                    $user->level = $level;
                    $downlinesTree[] = $user;
                }
            }
        }

        // Map downline users to their respective binary positions
        foreach ($downlinesTree as $user) {
            $positionKey = self::mapUserToPosition($user, $downlinesData);
            if ($positionKey) {
                $downlinesData[$positionKey] = $user;
            }
        }

        return $downlinesData;
    }

    /**
     * Determine the appropriate position key in the binary tree for a user.
     *
     * @param User $user
     * @param array $downlinesData
     * @return string|null
     */
    protected static function mapUserToPosition($user, $downlinesData)
    {
        // Define possible binary tree positions
        $positionMap = [
            1 => ['rootLeft' => 'left', 'rootRight' => 'right'],
            2 => [
                'rootLeftLeft' => ['rootLeft', 'left'], 
                'rootLeftRight' => ['rootLeft', 'right'],
                'rootRightLeft' => ['rootRight', 'left'],
                'rootRightRight' => ['rootRight', 'right']
            ],
            3 => [
                'leftLeftLeft' => ['rootLeftLeft', 'left'],
                'leftLeftRight' => ['rootLeftLeft', 'right'],
                'leftRightLeft' => ['rootLeftRight', 'left'],
                'leftRightRight' => ['rootLeftRight', 'right'],
                'rightLeftLeft' => ['rootRightLeft', 'left'],
                'rightLeftRight' => ['rootRightLeft', 'right'],
                'rightRightLeft' => ['rootRightRight', 'left'],
                'rightRightRight' => ['rootRightRight', 'right']
            ]
        ];

        foreach ($positionMap[$user->level] ?? [] as $positionKey => $criteria) {
            if (
                ($user->level == 1 && strtolower($user->position) == $criteria) ||
                (
                    $user->level > 1 && 
                    isset($downlinesData[$criteria[0]]) && 
                    strtolower($downlinesData[$criteria[0]]->username) === strtolower($user->placement) && 
                    strtolower($user->position) == $criteria[1]
                )
            ) {
                return $positionKey;
            }
        }

        return null;
    }

    static function dynamicComprBuilder($username, $stage, $depth = 3)
    {
        $downlinesTree = [];
        
        // Initialize the root user and main structure
        $rootUser = DynamicCompression::where(['username' => $username, 'dynamic_compr_settings_id' => $stage])
            ->with('userExtra')
            ->first();
        $downlinesData = ['root' => $rootUser];

        // Collect all downlines up to the specified depth
        for ($level = 1; $level <= $depth; $level++) {
            $downlines = DynamicCompression::userDownlinersPlacement($username, $stage, $level, 14);
            $downlineUsernames = $downlines['user'];
            
            // Fetch all users in one query to minimize database calls
            $downlineUsers = DynamicCompression::whereIn('username', $downlineUsernames)
                ->where('dynamic_compr_settings_id', $stage)
                ->with('userExtra')
                ->get()
                ->keyBy('username');

            foreach ($downlineUsernames as $userKey) {
                $user = $downlineUsers->get($userKey);
                if ($user) {
                    $user->level = $level;
                    $downlinesTree[] = $user;
                }
            }
        }

        // Map downline users to their respective binary positions
        foreach ($downlinesTree as $user) {
            $positionKey = self::mapUserToPosition($user, $downlinesData);
            if ($positionKey) {
                $downlinesData[$positionKey] = $user;
            }
        }

        return $downlinesData;
    }
}

