@extends('layouts.master')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="text-center mb-10">
        <h1 class="text-4xl font-bold text-blue-600 mb-2">Detail Department</h1>
        <p class="text-gray-500">Informasi lengkap mengenai department yang dipilih</p>
        <div class="mt-3 w-16 h-1 bg-blue-500 mx-auto rounded-full"></div>
    </div>

    <!-- Card Detail -->
    <div class="max-w-lg mx-auto bg-white shadow-xl rounded-2xl overflow-hidden">
        <div class="bg-blue-600 text-white py-4 px-6">
            <h3 class="text-2xl font-semibold text-center">{{ $departments->name }}</h3>
        </div>

        <div class="p-6">
            <div class="mb-4">
                <p class="text-gray-500 text-sm font-medium uppercase">Department Name</p>
                <p class="text-lg font-semibold text-gray-800 mt-1">
                    {{ $departments->nama_department }}
                </p>
            </div>

            <div class="pt-4 border-t border-gray-100 text-center">
                <a href="{{ route('departments.index') }}"
                   class="inline-flex items-center px-5 py-2.5 bg-blue-50 text-blue-600 font-medium rounded-xl hover:bg-blue-100 transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                         fill="none" 
                         viewBox="0 0 24 24" 
                         stroke-width="1.5" 
                         stroke="currentColor" 
                         class="w-5 h-5 mr-2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to List
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
