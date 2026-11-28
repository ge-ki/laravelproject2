<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\addtrainer;
use App\Models\addpackage;
use App\Models\addmember;
use App\Models\addequipment;
use App\Models\addattendance;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;



class apicontroller extends Controller
{
    public function addtrainer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],

            'mobile' => [
                'required',
                'string',
                'regex:/^\+?[0-9]{7,15}$/',
                'unique:addtrainers,mobile',
            ],

            'age' => ['required', 'integer', 'between:18,100'],
            'experience' => ['required', 'numeric', 'min:0', 'max:80'],
            'salary' => ['required', 'numeric', 'min:0', 'max:999999999.99'],
            'shift' => ['required', 'string', 'max:100'],

            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-zA-Z0-9_]+$/',
                'unique:addtrainers,username',
            ],

            'password' => [
                'required',
                'string',
                'max:72',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised(),
            ],
        ]);

        // Hash before storing. Never save the plain password.
        $validated['password'] = Hash::make($validated['password']);

        $trainer = Addtrainer::create($validated);

        return response()->json([
            'message' => 'Trainer created successfully.',
            'data' => $trainer,
        ], 201);
    }

    public function addtrainerpost(Request $request)
{
    $validated = $request->validate([
        'firstname' => ['required', 'string', 'max:100'],
        'lastname' => ['required', 'string', 'max:100'],

        'mobile' => [
            'required',
            'string',
            'regex:/^\+?[0-9]{7,15}$/',
            'unique:addtrainers,mobile',
        ],

        'age' => ['required', 'integer', 'between:18,100'],
        'experience' => ['required', 'numeric', 'between:0,80'],
        'salary' => ['required', 'numeric', 'between:0,999999999.99'],
        'shift' => ['required', 'in:morning,afternoon,evening'],

        'username' => [
            'required',
            'string',
            'min:3',
            'max:50',
            'regex:/^[A-Za-z0-9_]+$/',
            'unique:addtrainers,username',
        ],

        'password' => [
            'required',
            'string',
            'max:72',
            'confirmed',
            Password::min(12)->mixedCase()->numbers()->symbols(),
        ],
    ]);

    $validated['password'] = Hash::make($validated['password']);

    addtrainer::create($validated);

    return redirect()->route('addtrainer')
        ->with('success', 'Trainer added successfully.');
}

public function viewtrainer()
{
    $trainers = addtrainer::latest()->get();

    return view('viewtrainer', compact('trainers'));
}

public function trainershift()
{
    $trainers = addtrainer::latest()->get();

    return view('shifttrainer', compact('trainers'));
}
public function addpackage(Request $request)
{
    $validated = $request->validate([
        'packagename' => [
            'required',
            'string',
            'max:255',
        ],

        'packagedescription' => [
            'required',
            'string',
            'max:255',
        ],

        'packageamount' => [
            'required',
            'numeric',
            'min:0',
            'max:999999999.99',
        ],

        // Duration in whole months.
        'packageduration' => [
            'required',
            'integer',
            'min:1',
            'max:120',
        ],
    ]);

    $package = addpackage::create($validated);

    return response()->json([
        'message' => 'Package added successfully.',
        'data' => $package,
    ], 201);
}

public function storePackage(Request $request)
{
    $validated = $request->validate([
        'packagename' => ['required', 'string', 'max:255'],
        'packagedescription' => ['required', 'string', 'max:255'],
        'packageamount' => [
            'required',
            'numeric',
            'between:0,999999999.99',
        ],
        'packageduration' => [
            'required',
            'integer',
            'between:1,120',
        ],
    ]);

    addpackage::create($validated);

    return redirect()
        ->route('addpackage')
        ->with('success', 'Package added successfully.');
}

public function viewpackage()
{
    $packages = addpackage::latest()->get();

    return view('viewpackage', compact('packages'));
}

public function addequipmentapi(Request $request)
{
    $validated = $request->validate([
        'equipmentname' => ['required', 'string', 'max:255'],
        'equipmentdescription' => ['required', 'string', 'max:255'],

        'equipmentprice' => [
            'required',
            'numeric',
            'between:0,999999999.99',
        ],

        'equipmentunit' => [
            'required',
            'integer',
            'between:1,1000000',
        ],

        'equipmentpicture' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048', // Maximum 2 MB.
        ],
    ]);

    $path = $request->file('equipmentpicture')
        ->store('equipment', 'public');

    if (!$path) {
        abort(500, 'Unable to store equipment picture.');
    }

    $validated['equipmentpicture'] = $path;

    try {
        $equipment = addequipment::create($validated);
    } catch (\Throwable $exception) {
        // Remove the uploaded file if database insertion fails.
        Storage::disk('public')->delete($path);

        throw $exception;
    }

    if ($request->expectsJson()) {
        return response()->json([
            'message' => 'Equipment added successfully.',
            'data' => $equipment,
            'picture_url' => asset('storage/' . $path),
        ], 201);
    }

    return redirect()->route('addequipment')
        ->with('success', 'Equipment added successfully.');
}

public function addequipment(Request $request)
{
    $validated = $request->validate([
        'equipmentname' => ['required', 'string', 'max:255'],
        'equipmentdescription' => ['required', 'string', 'max:255'],
        'equipmentprice' => [
            'required',
            'numeric',
            'between:0,999999999.99',
        ],
        'equipmentunit' => [
            'required',
            'integer',
            'between:1,1000000',
        ],
        'equipmentpicture' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ]);

    // Store the image and save its path in the database.
    $path = $request->file('equipmentpicture')
        ->store('equipment', 'public');

    if (!$path) {
        abort(500, 'Unable to upload equipment picture.');
    }

    $validated['equipmentpicture'] = $path;

    try {
        $equipment = addequipment::create($validated);
    } catch (\Throwable $exception) {
        Storage::disk('public')->delete($path);

        throw $exception;
    }

    // JSON response for API requests.
    if ($request->expectsJson()) {
        return response()->json([
            'message' => 'Equipment added successfully.',
            'data' => $equipment,
            'picture_url' => asset('storage/' . $path),
        ], 201);
    }

    // Redirect for Blade form submissions.
    return redirect()->route('addequipment')
        ->with('success', 'Equipment added successfully.');
}

public function viewequipment()
{
    $equipments = Addequipment::latest()->get();

    return view('viewequipment', compact('equipments'));
}

public function createMember()
{
    $packages = addpackage::orderBy('packagename')->get();

    return view('addmember', compact('packages'));
}

public function storeMember(Request $request)
{
    $validated = $request->validate([
        'package_id' => [
            'required',
            'integer',
            'exists:addpackages,id',
        ],

        'firstname' => ['required', 'string', 'max:100'],
        'lastname' => ['required', 'string', 'max:100'],

        'mobile' => [
            'required',
            'string',
            'regex:/^\+?[0-9]{7,15}$/',
            'unique:addmembers,membermobile',
        ],

        'age' => ['required', 'integer', 'between:1,120'],
        'trainer' => ['required', 'string', 'max:100'],

        'username' => [
            'required',
            'string',
            'min:3',
            'max:50',
            'regex:/^[A-Za-z0-9_]+$/',
            'unique:addmembers,username',
        ],

        'password' => [
            'required',
            'string',
            'max:72',
            'confirmed',
            Password::min(12)->mixedCase()->numbers()->symbols(),
        ],

        'picture' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ]);

    // Fetch the selected package AFTER validation.
    $package = addpackage::findOrFail($validated['package_id']);

    $path = $request->file('picture')->store('members', 'public');

    if (!$path) {
        abort(500, 'Unable to upload profile picture.');
    }

    try {
        addmember::create([
            'memberfirstname' => $validated['firstname'],
            'memberlastname' => $validated['lastname'],
            'membermobile' => $validated['mobile'],
            'memberage' => $validated['age'],

            // Save the package ID and its duration.
            'package_id' => $package->id,
            'experiencepackage' => $package->packageduration,

            'membertrainer' => $validated['trainer'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'profilepicture' => $path,
        ]);
    } catch (\Throwable $exception) {
        Storage::disk('public')->delete($path);

        throw $exception;
    }

    return redirect()->route('addmember')
        ->with('success', 'Member added successfully.');
}
public function viewmember()
{
    $members = addmember::latest()->get();

    return view('viewmember', compact('members'));
}


public function memberpackage()
{
    $members = addmember::with('package')->latest()->get();

    return view('memberpackage', compact('members'));
}

public function addattendance()
{
    // Uses the timezone configured in config/app.php.
    $today = today()->toDateString();

    $members = addmember::with('package')
        ->orderBy('memberfirstname')
        ->get();

    $attendedMemberIds = Addattendance::where('attendance_date', $today)
        ->pluck('member_id')
        ->all();

    return view('addattendance', compact(
        'members',
        'attendedMemberIds',
        'today'
    ));
}

public function storeAttendance(Request $request)
{
    $validated = $request->validate([
        'member_id' => ['required', 'integer', 'exists:addmembers,id'],
    ]);

    $attendance = addattendance::firstOrCreate([
        'member_id' => $validated['member_id'],
        'attendance_date' => today()->toDateString(),
    ]);

    return redirect()->route('addattendance')->with(
        'success',
        $attendance->wasRecentlyCreated
            ? 'Attendance recorded successfully.'
            : 'Attendance already recorded for today.'
    );
}

public function viewattendance()
{
    $members = addmember::with('package')
        ->orderBy('memberfirstname')
        ->paginate(20);

    return view('viewattendance', compact('members'));
}

public function memberAttendance($id)
{
    $member = addmember::findOrFail($id);

    $attendances = addattendance::where('member_id', $member->id)
        ->orderByDesc('attendance_date')
        ->paginate(30);

    return view('memberattendance', compact('member', 'attendances'));
}

 public function trainerlogin(Request $request)
{
    $credentials = $request->validate([
        'username' => ['required', 'string', 'max:50'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::guard('trainer')->attempt([
        'username' => $credentials['username'],
        'password' => $credentials['password'],
        'is_approved' => true,
    ])) {
        $request->session()->regenerate();

        return redirect()->route('1trainerdashboard');
    }

    return back()
        ->withErrors([
            'username' => 'Incorrect credentials or your account is awaiting approval.',
        ])
        ->withInput($request->only('username'));
}

    public function trainerMembers()
{
    $members = \App\Models\addmember::latest()->get();

    return view('trainer.members', compact('members'));
}

public function myMembers()
{
    $trainer = auth('trainer')->user();

    $trainerName = trim(
        $trainer->firstname . ' ' . $trainer->lastname
    );

    $members = \App\Models\addmember::where(
        'membertrainer',
        $trainerName
    )->latest()->get();

    return view('trainer.mymembers', compact('members'));
}

public function trainerAttendance()
{
    $today = today()->toDateString();

    $members = \App\Models\addmember::with('package')
        ->orderBy('memberfirstname')
        ->get();

    $attendedMemberIds = \App\Models\addattendance::where(
        'attendance_date',
        $today
    )->pluck('member_id')->all();

    return view('trainer.attendance', compact(
        'members',
        'attendedMemberIds',
        'today'
    ));
}

public function storeTrainerAttendance(\Illuminate\Http\Request $request)
{
    $validated = $request->validate([
        'member_id' => ['required', 'integer', 'exists:addmembers,id'],
    ]);

    $attendance = \App\Models\addattendance::firstOrCreate([
        'member_id' => $validated['member_id'],
        'attendance_date' => today()->toDateString(),
    ]);

    return redirect()->route('trainer.attendance')->with(
        'success',
        $attendance->wasRecentlyCreated
            ? 'Attendance recorded successfully.'
            : 'Attendance already recorded for today.'
    );
}
public function trainerViewAttendance()
{
    $members = \App\Models\addmember::with('package')
        ->orderBy('memberfirstname')
        ->paginate(20);

    return view('trainer.viewattendance', compact('members'));
}

public function trainerMemberAttendance($id)
{
    $member = \App\Models\addmember::findOrFail($id);

    $attendances = \App\Models\Addattendance::where('member_id', $member->id)
        ->orderByDesc('attendance_date')
        ->paginate(30);

    return view('trainer.memberattendance', compact(
        'member',
        'attendances'
    ));
}

public function trainerPackageList()
{
    $packages = \App\Models\Addpackage::latest()->get();

return view('trainer.viewpackagelist', compact('packages'));
}

public function trainerEquipmentList()
{
    $equipments = \App\Models\addequipment::latest()->get();

    return view('trainer.viewequipmentlist', compact('equipments'));
}
//member login
public function memberlogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('member')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->route('member.home');
        }

        return back()
            ->withErrors([
                'username' => 'Incorrect username or password.',
            ])
            ->withInput($request->only('username'));
    }

    public function logout(Request $request)
    {
        Auth::guard('member')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('memberlogin');
    }

    //member to view packages
    public function memberPackages()
{
    $packages = \App\Models\addpackage::latest()->get();

    return view('member.packages', compact('packages'));
}
//member to view equipment
public function memberEquipment()
{
    $equipments = \App\Models\addequipment::latest()->get();

    return view('member.equipment', compact('equipments'));
}
//member to view trainers
public function memberTrainers()
{
    $trainers = \App\Models\addtrainer::select(
        'id',
        'firstname',
        'lastname',
        'experience',
        'mobile',
        'age',
        'salary',
        'shift'
    )
        ->orderBy('firstname')
        ->get();

    return view('member.trainers', compact('trainers'));
}
//member to view attendance
public function memberAttendanceHistory()
{
    $member = auth('member')->user();

    $attendances = \App\Models\Addattendance::where(
        'member_id',
        $member->id
    )
        ->orderByDesc('attendance_date')
        ->paginate(30);

    return view('member.attendance', compact('member', 'attendances'));
}
//login admin
 public function adminlogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::guard('admin')->attempt($credentials)) {
            return back()
                ->withErrors([
                    'username' => 'Incorrect username or password.',
                ])
                ->withInput($request->only('username'));
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    public function adminlogout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('adminlogin');
    }
//approve trainer
public function store(Request $request)
    {
        $validated = $request->validate([
            'firstname' => ['required', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],

            'mobile' => [
                'required',
                'string',
                'regex:/^\+?[0-9]{7,15}$/',
                'unique:addtrainers,mobile',
            ],

            'age' => ['required', 'integer', 'between:18,100'],
            'experience' => ['required', 'numeric', 'between:0,80'],

            'username' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[A-Za-z0-9_]+$/',
                'unique:addtrainers,username',
            ],

            'password' => [
                'required',
                'string',
                'max:72',
                'confirmed',
                Password::min(12)->mixedCase()->numbers()->symbols(),
            ],
        ]);

        $trainer = new addtrainer();

        $trainer->firstname = $validated['firstname'];
        $trainer->lastname = $validated['lastname'];
        $trainer->mobile = $validated['mobile'];
        $trainer->age = $validated['age'];
        $trainer->experience = $validated['experience'];
        $trainer->username = $validated['username'];
        $trainer->password = Hash::make($validated['password']);

        // Set these on the server, never from public signup data.
        $trainer->salary = '0';
        $trainer->shift = 'pending';
        $trainer->is_approved = false;

        $trainer->save();

        return redirect()->route('trainerlogin')->with(
            'success',
            'Signup received. Please wait for admin approval before logging in.'
        );
    }

 public function index()
    {
        $trainers = addtrainer::where('is_approved', false)
            ->latest()
            ->get();

        return view('approvetrainer', compact('trainers'));
    }

    public function approve(Request $request, $id)
    {
        $validated = $request->validate([
            'salary' => ['required', 'numeric', 'between:0,999999999.99'],
            'shift' => ['required', 'in:morning,afternoon,evening'],
        ]);

        $trainer = addtrainer::where('is_approved', false)
            ->findOrFail($id);

        $trainer->salary = $validated['salary'];
        $trainer->shift = $validated['shift'];
        $trainer->is_approved = true;
        $trainer->save();

        return redirect()->route('admin.trainers.pending')
            ->with('success', 'Trainer approved successfully.');
    }
//edit and delete trainer
public function editTrainer($id)
{
    $trainer = addtrainer::findOrFail($id);

    return view('edittrainer', compact('trainer'));
}

public function updateTrainer(Request $request, $id)
{
    $trainer = addtrainer::findOrFail($id);

    $validated = $request->validate([
        'firstname' => ['required', 'string', 'max:100'],
        'lastname' => ['required', 'string', 'max:100'],

        'mobile' => [
            'required',
            'string',
            'regex:/^\+?[0-9]{7,15}$/',
            Rule::unique('addtrainers', 'mobile')->ignore($trainer->id),
        ],

        'age' => ['required', 'integer', 'between:18,100'],
        'experience' => ['required', 'numeric', 'between:0,80'],
        'salary' => ['required', 'numeric', 'between:0,999999999.99'],
        'shift' => ['required', 'in:morning,afternoon,evening'],

        'username' => [
            'required',
            'string',
            'min:3',
            'max:50',
            'regex:/^[A-Za-z0-9_]+$/',
            Rule::unique('addtrainers', 'username')->ignore($trainer->id),
        ],

        'password' => [
            'nullable',
            'string',
            'max:72',
            'confirmed',
            Password::min(12)->mixedCase()->numbers()->symbols(),
        ],
    ]);

    // Keep the existing password unless the admin enters a new one.
    if ($request->filled('password')) {
        $validated['password'] = Hash::make($validated['password']);
    } else {
        unset($validated['password']);
    }

    $trainer->update($validated);

    return redirect()->route('viewtrainer')
        ->with('success', 'Trainer updated successfully.');
}

public function deleteTrainer($id)
{
    $trainer = addtrainer::findOrFail($id);
    $trainer->delete();

    return redirect()->route('viewtrainer')
        ->with('success', 'Trainer deleted successfully.');
}
//edit and delete package
public function editPackage($id)
{
    $package = Addpackage::findOrFail($id);

    return view('editpackage', compact('package'));
}

public function updatePackage(Request $request, $id)
{
    $package = Addpackage::findOrFail($id);

    $validated = $request->validate([
        'packagename' => ['required', 'string', 'max:255'],
        'packagedescription' => ['required', 'string', 'max:255'],
        'packageamount' => [
            'required',
            'numeric',
            'between:0,999999999.99',
        ],
        'packageduration' => [
            'required',
            'integer',
            'between:1,120',
        ],
    ]);

    $package->update($validated);

    return redirect()->route('viewpackage')
        ->with('success', 'Package updated successfully.');
}

public function deletePackage($id)
{
    $package = Addpackage::findOrFail($id);

    // Prevent deleting a package currently assigned to members.
    if (\App\Models\addmember::where('package_id', $package->id)->exists()) {
        return redirect()->route('viewpackage')
            ->with('error', 'This package is assigned to members and cannot be deleted.');
    }

    $package->delete();

    return redirect()->route('viewpackage')
        ->with('success', 'Package deleted successfully.');
}
//edit and delete member
public function editMember($id)
{
    $member = addmember::findOrFail($id);
    $packages = addpackage::orderBy('packagename')->get();

    return view('editmember', compact('member', 'packages'));
}

public function updateMember(Request $request, $id)
{
    $member = addmember::findOrFail($id);

    $validated = $request->validate([
        'memberfirstname' => ['required', 'string', 'max:100'],
        'memberlastname' => ['required', 'string', 'max:100'],

        'membermobile' => [
            'required',
            'string',
            'regex:/^\+?[0-9]{7,15}$/',
            Rule::unique('addmembers', 'membermobile')->ignore($member->id),
        ],

        'memberage' => ['required', 'integer', 'between:1,120'],
        'package_id' => ['required', 'integer', 'exists:addpackages,id'],
        'membertrainer' => ['required', 'string', 'max:100'],

        'username' => [
            'required',
            'string',
            'min:3',
            'max:50',
            'regex:/^[A-Za-z0-9_]+$/',
            Rule::unique('addmembers', 'username')->ignore($member->id),
        ],

        'password' => [
            'nullable',
            'string',
            'max:72',
            'confirmed',
            Password::min(12)->mixedCase()->numbers()->symbols(),
        ],

        'profilepicture' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ]);

    $package = addpackage::findOrFail($validated['package_id']);

    $data = [
        'memberfirstname' => $validated['memberfirstname'],
        'memberlastname' => $validated['memberlastname'],
        'membermobile' => $validated['membermobile'],
        'memberage' => $validated['memberage'],
        'package_id' => $package->id,
        'experiencepackage' => $package->packageduration,
        'membertrainer' => $validated['membertrainer'],
        'username' => $validated['username'],
    ];

    if ($request->filled('password')) {
        $data['password'] = Hash::make($validated['password']);
    }

    $oldPicture = $member->profilepicture;
    $newPicture = null;

    if ($request->hasFile('profilepicture')) {
        $newPicture = $request->file('profilepicture')
            ->store('members', 'public');

        if (!$newPicture) {
            abort(500, 'Unable to upload profile picture.');
        }

        $data['profilepicture'] = $newPicture;
    }

    try {
        $member->update($data);
    } catch (\Throwable $exception) {
        if ($newPicture) {
            Storage::disk('public')->delete($newPicture);
        }

        throw $exception;
    }

    if ($newPicture && $oldPicture) {
        Storage::disk('public')->delete($oldPicture);
    }

    return redirect()->route('viewmember')
        ->with('success', 'Member updated successfully.');
}

public function deleteMember($id)
{
    $member = addmember::findOrFail($id);
    $picture = $member->profilepicture;

    $member->delete();

    if ($picture) {
        Storage::disk('public')->delete($picture);
    }

    return redirect()->route('viewmember')
        ->with('success', 'Member deleted successfully.');
}
//edit and delete equipment
public function editEquipment($id)
{
    $equipment = Addequipment::findOrFail($id);

    return view('editequipment', compact('equipment'));
}

public function updateEquipment(Request $request, $id)
{
    $equipment = Addequipment::findOrFail($id);

    $validated = $request->validate([
        'equipmentname' => ['required', 'string', 'max:255'],
        'equipmentdescription' => ['required', 'string', 'max:255'],
        'equipmentprice' => [
            'required',
            'numeric',
            'between:0,999999999.99',
        ],
        'equipmentunit' => [
            'required',
            'integer',
            'between:1,1000000',
        ],
        'equipmentpicture' => [
            'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:2048',
        ],
    ]);

    $data = [
        'equipmentname' => $validated['equipmentname'],
        'equipmentdescription' => $validated['equipmentdescription'],
        'equipmentprice' => $validated['equipmentprice'],
        'equipmentunit' => $validated['equipmentunit'],
    ];

    $oldPicture = $equipment->equipmentpicture;
    $newPicture = null;

    if ($request->hasFile('equipmentpicture')) {
        $newPicture = $request->file('equipmentpicture')
            ->store('equipment', 'public');

        if (!$newPicture) {
            abort(500, 'Unable to upload equipment picture.');
        }

        $data['equipmentpicture'] = $newPicture;
    }

    try {
        $equipment->update($data);
    } catch (\Throwable $exception) {
        if ($newPicture) {
            Storage::disk('public')->delete($newPicture);
        }

        throw $exception;
    }

    if ($newPicture && $oldPicture) {
        Storage::disk('public')->delete($oldPicture);
    }

    return redirect()->route('viewequipment')
        ->with('success', 'Equipment updated successfully.');
}

public function deleteEquipment($id)
{
    $equipment = Addequipment::findOrFail($id);
    $picture = $equipment->equipmentpicture;

    $equipment->delete();

    if ($picture) {
        Storage::disk('public')->delete($picture);
    }

    return redirect()->route('viewequipment')
        ->with('success', 'Equipment deleted successfully.');
}
//about us
public function aboutus()
{
    return view('aboutus');
}
//home page
public function home()
{
    return view('home');
}
//admin dashboard
    private function dashboardData(): array
    {
        $today = today();
        $start = $today->copy()->subDays(6);

        $attendanceByDate = addattendance::query()
            ->whereBetween('attendance_date', [
                $start->toDateString(),
                $today->toDateString(),
            ])
            ->selectRaw(
                'attendance_date, COUNT(DISTINCT member_id) as total'
            )
            ->groupBy('attendance_date')
            ->pluck('total', 'attendance_date');

        $labels = [];
        $attendance = [];

        for ($day = $start->copy(); $day->lte($today); $day->addDay()) {
            $labels[] = $day->format('D, M j');

            $attendance[] = (int) (
                $attendanceByDate[$day->toDateString()] ?? 0
            );
        }

        return [
            'totals' => [
                'members' => addmember::count(),
                'trainers' => addtrainer::where('is_approved', true)->count(),
                'equipment' => addequipment::count(),
                'packages' => addpackage::count(),
            ],
            'attendance' => [
                'labels' => $labels,
                'values' => $attendance,
            ],
        ];
    }

    public function index2()
    {
        $dashboard = $this->dashboardData();

        return view('admindashboard', compact('dashboard'));
    }

    public function stats()
    {
        return response()
            ->json($this->dashboardData())
            ->header('Cache-Control', 'no-store');
    }
    public function adminlogin1(Request $request)
{
    $credentials = $request->validate([
        'username' => ['required', 'string', 'max:50'],
        'password' => ['required', 'string'],
    ]);

    if (Auth::guard('admin')->attempt($credentials)) {
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    return back()
        ->withErrors([
            'username' => 'Incorrect username or password.',
        ])
        ->withInput($request->only('username'));
}
//trainer dashboard
private function dashboardData1(): array
    {
        $trainer = auth('trainer')->user();

        $trainerName = trim(
            $trainer->firstname . ' ' . $trainer->lastname
        );

        $today = today();
        $start = $today->copy()->subDays(6);

        $attendanceByDate = addattendance::query()
            ->whereBetween('attendance_date', [
                $start->toDateString(),
                $today->toDateString(),
            ])
            ->selectRaw(
                'attendance_date, COUNT(DISTINCT member_id) as total'
            )
            ->groupBy('attendance_date')
            ->pluck('total', 'attendance_date');

        $labels = [];
        $values = [];

        for ($day = $start->copy(); $day->lte($today); $day->addDay()) {
            $labels[] = $day->format('D, M j');

            $values[] = (int) (
                $attendanceByDate[$day->toDateString()] ?? 0
            );
        }

        return [
            'totals' => [
                'members' => addmember::count(),

                'my_members' => addmember::where(
                    'membertrainer',
                    $trainerName
                )->count(),

                'equipment' => addequipment::count(),
                'packages' => addpackage::count(),
            ],

            'attendance' => [
                'labels' => $labels,
                'values' => $values,
            ],
        ];
    }

    public function index3()
    {
        $dashboard = $this->dashboardData1();

        return view('1trainerdashboard', compact('dashboard'));
    }

    public function stats1()
    {
        return response()
            ->json($this->dashboardData1())
            ->header('Cache-Control', 'no-store');
    }
    //logout trainer
    public function logouttrainer(Request $request)
{
    Auth::guard('trainer')->logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('trainerlogin');
}
//memeber dashboard
private function memberDashboardData(): array
{
    $member = \App\Models\addmember::with('package')
        ->findOrFail(auth('member')->id());

    $trainerName = trim((string) $member->membertrainer);

    $matchingTrainers = collect();

    if ($trainerName !== '') {
        $matchingTrainers = \App\Models\addtrainer::where('is_approved', true)
            ->whereRaw(
                "TRIM(CONCAT(firstname, ' ', lastname)) = ?",
                [$trainerName]
            )
            ->limit(2)
            ->get(['id', 'shift']);
    }

    $trainer = $matchingTrainers->count() === 1
        ? $matchingTrainers->first()
        : null;

    return [
        'totals' => [
            'trainers' => \App\Models\addtrainer::where(
                'is_approved',
                true
            )->count(),

            'equipment' => \App\Models\addequipment::count(),
            'packages' => \App\Models\addpackage::count(),
        ],

        'personal' => [
            'name' => trim(
                $member->memberfirstname . ' ' . $member->memberlastname
            ),

            'fee' => $member->package
                ? (float) $member->package->packageamount
                : null,

            'package' => $member->package?->packagename,
            'trainer' => $trainerName !== '' ? $trainerName : 'Not assigned',
            'shift' => $trainer?->shift ?? 'Unavailable',
        ],
    ];
}

public function memberDashboard()
{
    $dashboard = $this->memberDashboardData();

    return view('1memberdashboard', compact('dashboard'));
}

public function memberDashboardStats()
{
    return response()
        ->json($this->memberDashboardData())
        ->header('Cache-Control', 'no-store');
}
}

