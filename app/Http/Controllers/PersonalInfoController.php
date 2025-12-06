<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Customer;
use App\Models\CarOwner;
use App\Models\Auto;
use App\Models\Van;
use App\Models\Suv;
use App\Models\User;

class PersonalInfoController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        return view('personal-info', ['email' => $user->email]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'dob' => [
                'required',
                'date',
                function ($attribute, $value, $fail) {
                    $age = \Carbon\Carbon::parse($value)->age;
                    if ($age < 18) {
                        $fail('You must be at least 18 years old.');
                    }
                },
            ],
            'contact_number' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'car_owner' => 'sometimes|boolean',
            'zip_code' => 'nullable|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($request->has('car_owner') && $request->car_owner) {
            CarOwner::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'firstname' => $request->firstname,
                    'lastname' => $request->lastname,
                    'gender' => $request->gender,
                    'dob' => $request->dob,
                    'contact_number' => $request->contact_number,
                    'address' => $request->address,
                    'zip_code' => $request->zip_code,
                ]
            );
            $user->user_type = 'car_owner';
        } else {
            Customer::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'firstname' => $request->firstname,
                    'lastname' => $request->lastname,
                    'gender' => $request->gender,
                    'dob' => $request->dob,
                    'contact_number' => $request->contact_number,
                    'address' => $request->address,
                ]
            );
            $user->user_type = 'customer';
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            $avatarName = time() . '_' . $user->id . '.' . $request->avatar->extension();
            $request->avatar->storeAs('public/avatars', $avatarName);
            $user->avatar = $avatarName;
        }

        $user->save();

        // Refresh the authenticated user in session to reflect the updated user_type
        Auth::setUser($user);

        if ($user->user_type === 'car_owner') {
            return redirect('/car-owner-dashboard');
        } else {
            return redirect('/car-filter-dashboard');
        }
    }

    /**
     * Show the account details form.
     */
    public function showAccountDetails()
    {
        $user = Auth::user();
        return view('customer-account-details', compact('user'));
    }

    /**
     * Update the user's account details.
     */
    public function updateAccountDetails(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female,other',
            'contact_number' => 'required|string|max:20',
            'birth_date' => 'required|date|before:today',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'current_password' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Verify current password if user is trying to change password
        if ($request->filled('current_password')) {
            if (!password_verify($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
        }

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && file_exists(storage_path('app/public/avatars/' . $user->avatar))) {
                unlink(storage_path('app/public/avatars/' . $user->avatar));
            }

            $avatarName = time() . '_' . $user->id . '.' . $request->avatar->extension();
            $request->avatar->storeAs('public/avatars', $avatarName);
            $user->avatar = $avatarName;
        }

        // Update user personal information
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->gender = $request->gender;
        $user->contact_number = $request->contact_number;
        $user->birth_date = $request->birth_date;

        $user->save();

        // Update or create customer record if user is a customer
        if ($user->user_type === 'customer') {
            Customer::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'firstname' => $request->first_name,
                    'lastname' => $request->last_name,
                    'gender' => $request->gender,
                    'dob' => $request->birth_date,
                    'contact_number' => $request->contact_number,
                ]
            );
        }

        // Note: Car owner database updates will be handled separately according to different plan

        return back()->with('success', 'Account details updated successfully!');
    }

    /**
     * Show the car owner account details form.
     */
    public function showCarOwnerAccountDetails()
    {
        $user = Auth::user();
        $carOwner = $user->carOwner;

        return view('carowner-account-details', compact('user', 'carOwner'));
    }

    /**
     * Update the car owner's account details.
     */
    public function updateCarOwnerAccountDetails(Request $request)
    {
        $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female,other',
            'contact_number' => 'nullable|string|max:20',
            'birth_date' => 'nullable|date|before:today',
            'zip_code' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'email' => 'nullable|email|max:255',
            'current_password' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        // Verify current password if user is trying to change password or email
        if ($request->filled('current_password')) {
            if (!password_verify($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
        }

        // Update password if provided
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        // Handle avatar upload
        if ($request->hasFile('avatar')) {
            // Delete old avatar if exists
            if ($user->avatar && file_exists(storage_path('app/public/avatars/' . $user->avatar))) {
                unlink(storage_path('app/public/avatars/' . $user->avatar));
            }

            $avatarName = time() . '_' . $user->id . '.' . $request->avatar->extension();
            $request->avatar->storeAs('public/avatars', $avatarName);
            $user->avatar = $avatarName;
        }

        // Update user personal information (only if provided)
        if ($request->filled('first_name')) {
            $user->first_name = $request->first_name;
        }
        if ($request->filled('last_name')) {
            $user->last_name = $request->last_name;
        }
        if ($request->filled('gender')) {
            $user->gender = $request->gender;
        }
        if ($request->filled('contact_number')) {
            $user->contact_number = $request->contact_number;
        }
        if ($request->filled('birth_date')) {
            $user->birth_date = $request->birth_date;
        }
        if ($request->filled('email')) {
            $user->email = $request->email;
        }

        $user->save();

        // Update car owner record
        /** @var \App\Models\CarOwner|null $carOwner */
        $carOwner = $user->carOwner;
        if ($carOwner) {
            if ($request->filled('first_name')) {
                $carOwner->firstname = $request->first_name;
            }
            if ($request->filled('last_name')) {
                $carOwner->lastname = $request->last_name;
            }
            if ($request->filled('gender')) {
                $carOwner->gender = $request->gender;
            }
            if ($request->filled('contact_number')) {
                $carOwner->contact_number = $request->contact_number;
            }
            if ($request->filled('birth_date')) {
                $carOwner->dob = $request->birth_date;
            }
            if ($request->filled('zip_code')) {
                $carOwner->zip_code = $request->zip_code;
            }
            if ($request->filled('address')) {
                $carOwner->address = $request->address;
            }
            $carOwner->save();
        }

        // Update contact number in all existing vehicles if contact number was changed
        if ($request->filled('contact_number')) {
            // Update contact number in all vehicles owned by this car owner
            Auto::where('owner', $user->email)->update(['contact_number' => $request->contact_number]);
            Van::where('owner', $user->email)->update(['contact_number' => $request->contact_number]);
            Suv::where('owner', $user->email)->update(['contact_number' => $request->contact_number]);
        }

        return back()->with('success', 'Car owner account details updated successfully! Contact number has been updated in all your registered vehicles.');
    }
}
