<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\StudentPreference;
use App\Models\StudentBadge;

class StudentProfileController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Show Profile
    |--------------------------------------------------------------------------
    */

    public function edit()
    {
        $user = Auth::guard('student')->user();

        $preference = StudentPreference::where(
            'user_id',
            $user->id
        )->first();

        /*
        |--------------------------------------------------------------------------
        | Get Earned Badges
        |--------------------------------------------------------------------------
        */

        $badges = StudentBadge::with('badge')
            ->where('user_id', $user->id)
            ->latest('awarded_at')
            ->get();

        return view(
            'student.profile',
            compact(
                'user',
                'preference',
                'badges'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Profile
    |--------------------------------------------------------------------------
    */

    public function update(Request $request)
    {
        $user = Auth::guard('student')->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'character_style' => ['required', Rule::in(['girl', 'boy', 'neutral'])],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);


        /*
        |--------------------------------------------------------------------------
        | Update Name & Email
        |--------------------------------------------------------------------------
        */

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->character_style = $validated['character_style'];


        /*
        |--------------------------------------------------------------------------
        | Upload New Profile Picture
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('profile_picture')) {

            // Store old picture path
            $oldPicture = $user->profile_picture;


            // Store new picture
            $newPicture = $request->file('profile_picture')
                ->store('profile-pictures', 'public');


            // Save new picture path
            $user->profile_picture = $newPicture;


            /*
            |--------------------------------------------------------------------------
            | Delete Old Picture
            |--------------------------------------------------------------------------
            */

            if ($oldPicture) {
                Storage::disk('public')->delete($oldPicture);
            }
        }


        $user->save();


        return redirect()
            ->route('student.profile')
            ->with('success', 'Profile updated successfully!');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password:student'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::guard('student')->user();
        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('student.profile')
            ->with('success', 'Password updated successfully.');
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Profile Picture
    |--------------------------------------------------------------------------
    */

    public function deletePicture()
    {
        $user = Auth::guard('student')->user();


        /*
        |--------------------------------------------------------------------------
        | Delete Picture From Storage
        |--------------------------------------------------------------------------
        */

        if ($user->profile_picture) {

            Storage::disk('public')
                ->delete($user->profile_picture);
        }


        /*
        |--------------------------------------------------------------------------
        | Remove Picture Path From Database
        |--------------------------------------------------------------------------
        */

        $user->profile_picture = null;

        $user->save();


        return redirect()
            ->route('student.profile')
            ->with('success', 'Profile picture removed successfully!');
    }
}
