@extends('layouts.auth')
@section('title', 'Create Account — NestVault')

@section('content')

<div class="max-w-xl mx-auto bg-white shadow-xl rounded-2xl p-8">

    <h2 class="text-2xl font-bold text-gray-800 mb-2">
        Register as Builder
    </h2>
    <p class="text-gray-500 mb-6">
        Create your company account to manage projects & listings
    </p>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('builder.register') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        <!-- Company Name -->
        <div>
            <label class="text-sm font-semibold text-gray-600">Company Name</label>
            <input type="text" name="company_name" placeholder="ABC Developers"
                class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <!-- Email + Phone -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-semibold text-gray-600">Email</label>
                <input type="email" name="email" placeholder="company@email.com"
                    class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>

            <div>
                <label class="text-sm font-semibold text-gray-600">Phone</label>
                <input type="text" name="phone" placeholder="+91 9876543210"
                    class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
        </div>

        <!-- Registration -->
        <div>
            <label class="text-sm font-semibold text-gray-600">Registration Number</label>
            <input type="text" name="registration_number" placeholder="Company Reg No"
                class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <!-- Project Type -->
        <div>
            <label class="text-sm font-semibold text-gray-600">Project Type</label>
            <select name="project_type"
                class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="">Select Project Type</option>
                <option value="residential">Residential</option>
                <option value="commercial">Commercial</option>
            </select>
        </div>

        <!-- File Upload -->
        <div>
            <label class="text-sm font-semibold text-gray-600">Upload Company Document</label>
            <input type="file" name="document"
                class="w-full mt-1 border rounded-lg px-3 py-2 bg-gray-50">
        </div>

        <!-- Password -->
        <div>
            <label class="text-sm font-semibold text-gray-600">Password</label>
            <input type="password" name="password" placeholder="••••••••"
                class="w-full mt-1 border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 outline-none">
        </div>

        <!-- Button -->
        <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 transition text-white py-3 rounded-xl font-semibold shadow-md">
            Register as Builder 🚀
        </button>

    </form>
</div>

@endsection