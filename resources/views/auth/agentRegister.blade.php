@extends('layouts.auth')
@section('title', 'Create Account — NestVault')
@section('content')
<style>
.input {
  @apply w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500;
}
</style>
<div class="min-h-screen flex items-center justify-center bg-gray-100">
  <div class="w-full max-w-4xl bg-white shadow-lg rounded-2xl p-8">

    <h2 class="text-2xl font-bold mb-6">Agent Registration</h2>

    <form class="space-y-6">

      <!-- Basic Info -->
      <div class="grid grid-cols-2 gap-4">
        <input type="text" placeholder="Full Name" class="input">
        <input type="email" placeholder="Email" class="input">
        <input type="text" placeholder="Phone (+91...)" class="input">
        <input type="password" placeholder="Password" class="input">
      </div>

      <!-- Professional -->
      <div class="grid grid-cols-2 gap-4">
        <input type="text" placeholder="License Number" class="input">
        <input type="number" placeholder="Experience (years)" class="input">
        
        <select class="input">
          <option>Specialization</option>
          <option>Residential</option>
          <option>Commercial</option>
        </select>

        <input type="text" placeholder="Languages (e.g. English, Hindi)" class="input">
      </div>

      <!-- Company Ownership -->
      <div>
        <label class="font-semibold">Do you own a company?</label>
        <div class="flex gap-4 mt-2">
          <label><input type="radio" name="company_owner" value="yes"> Yes</label>
          <label><input type="radio" name="company_owner" value="no"> No</label>
        </div>
      </div>

      <!-- Company Fields -->
      <div class="grid grid-cols-2 gap-4">
        <input type="text" placeholder="Company Name" class="input">
        <input type="text" placeholder="Registration Number" class="input">
        <input type="text" placeholder="Company Website" class="input">
        <input type="text" placeholder="Company Address" class="input">
      </div>

      <!-- Location -->
      <div class="grid grid-cols-3 gap-4">
        <select class="input">
          <option>Country</option>
        </select>
        <select class="input">
          <option>State</option>
        </select>
        <input type="text" placeholder="City" class="input">
      </div>

      <!-- Upload -->
      <div class="grid grid-cols-2 gap-4">
        <input type="file" class="input">
        <input type="file" class="input">
      </div>

      <!-- Submit -->
      <button class="w-full bg-purple-600 text-white py-3 rounded-xl hover:bg-purple-700">
        Register as Agent
      </button>

    </form>
  </div>
</div>

@endsection