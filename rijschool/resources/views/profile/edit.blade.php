@extends('layouts.layoutadmin')
{{-- Dit is alleen de navigatiebalk bovenaan --}}
@section('breadcrumb')
    <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
        <div class="flex items-center space-x-2 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="text-teal-600 hover:text-teal-700 transition">
                <i class="fad fa-home mr-1"></i>
                Dashboard
            </a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-700 font-semibold">Profiel Instellingen</span>
        </div>
    </div>
@endsection
@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-2xl font-semibold text-gray-800">
                    Profiel Instellingen
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Beheer je accountinformatie en beveiligingsinstellingen
                </p>
            </div>

            <div class="space-y-6">
                <!-- Profiel Informatie Sectie -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <!-- Wachtwoord Updaten Sectie -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <!-- Account Verwijderen Sectie -->
                <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
