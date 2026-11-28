<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trainer</title>
          <link rel="stylesheet" href="{{ asset('CSS/trainerlogin.css') }}">


</head>
<body>
    <main class="login-card">
        <header class="login-header">
            <h1>TRAINER SIGN UP</h1>
        </header>

        <div class="login-content">
       <form action="{{ route('trainer.signup.store') }}" method="POST">
    @csrf

    @if ($errors->any())
        <ul role="alert" style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

   
    <div class="field">
        <label for="firstname">First Name</label>
        <input
            type="text"
            id="firstname"
            name="firstname"
            value="{{ old('firstname') }}"
            placeholder="First Name"
            autocomplete="given-name"
            maxlength="100"
            required
        >
    </div>

    <div class="field">
        <label for="lastname">Last Name</label>
        <input
            type="text"
            id="lastname"
            name="lastname"
            value="{{ old('lastname') }}"
            placeholder="Last Name"
            autocomplete="family-name"
            maxlength="100"
            required
        >
    </div>

    <div class="field">
        <label for="mobile">Mobile</label>
        <input
            type="tel"
            id="mobile"
            name="mobile"
            value="{{ old('mobile') }}"
            placeholder="Mobile number"
            autocomplete="tel"
            pattern="\+?[0-9]{7,15}"
            title="Enter 7–15 digits, optionally starting with +"
            required
        >
    </div>

    <div class="field">
        <label for="age">Age</label>
        <input
            type="number"
            id="age"
            name="age"
            value="{{ old('age') }}"
            min="18"
            max="100"
            step="1"
            required
        >
    </div>

    <div class="field">
        <label for="experience">Experience (years)</label>
        <input
            type="number"
            id="experience"
            name="experience"
            value="{{ old('experience') }}"
            min="0"
            max="80"
            step="0.5"
            required
        >
    </div>

    <div class="field">
        <label for="salary">Salary</label>
        <input
            type="number"
            id="salary"
            name="salary"
            value="{{ old('salary', '0') }}"
            min="0"
            max="999999999.99"
            step="0.01"
            required
        >
    </div>

    <div class="field">
        <label for="shift">Shift</label>
        <select id="shift" name="shift" required>
            <option value="">Select shift</option>
            <option value="morning" @selected(old('shift') === 'morning')>
                Morning
            </option>
            <option value="afternoon" @selected(old('shift') === 'afternoon')>
                Afternoon
            </option>
            <option value="evening" @selected(old('shift') === 'evening')>
                Evening
            </option>
        </select>
    </div>

    <div class="field">
        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            value="{{ old('username') }}"
            placeholder="Username"
            autocomplete="username"
            minlength="3"
            maxlength="50"
            pattern="[A-Za-z0-9_]+"
            title="Use letters, numbers, and underscores only"
            required
        >
    </div>

    <div class="field">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            autocomplete="new-password"
            minlength="12"
            maxlength="72"
            required
        >
    </div>

    <div class="field">
        <label for="password_confirmation">Confirm Password</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            autocomplete="new-password"
            minlength="12"
            maxlength="72"
            required
        >
    </div>


    <button type="submit" class="login-button">SIGNUP</button>
</form>
            <p class="signup-text">
                Already have an account?
                <a href="{{ route('1trainerdashboard') }}">Click here to Signup</a>
            </p>
        </div>
    </main>
</body>
</html>