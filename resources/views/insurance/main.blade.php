@extends('layouts.insuranceLayout')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden mb-4">
    <!-- Colored Header Bar -->
    <div class="h-6 bg-[#023162]"></div>

    <!-- Form Content -->
    <div class="p-8">
        <!-- Form Header -->
            <h1 class="text-3xl font-bold text-gray-800">FIRE INSURANCE (TR)</h1>
            <p class="text-gray-600 mt-2">
                Please see below the quotation request details and upload the quotation at the end of the page.
            </p>
    </div>
</div>


<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden mb-4">
    <!-- Colored Header Bar -->

    <!-- Form Content -->
    <div class="p-8">

        <!-- Start Form -->
        <form action="#" method="POST">
            @csrf

            <div class="grid grid-cols-2 gap-6">
                <div class="flex items-center">
                    <label class="text-gray-800 font-medium mr-2">
                        Name of Assured:
                    </label>
                    <span class="text-gray-700">
                        Juan Dela Cruz
                    </span>
                </div>

                <div class="flex items-center">
                    <label class="text-gray-800 font-medium mr-2">
                        TIN No:
                    </label>
                    <span class="text-gray-700">
                        123-456-789
                    </span>
                </div>

                <div class="flex items-center">
                    <label class="text-gray-800 font-medium mr-2">
                        Location Risk:
                    </label>
                    <span class="text-gray-700">
                        America USA
                    </span>
                </div>

                <div class="flex items-center">
                    <label class="text-gray-800 font-medium mr-2">
                        Nature of Business:
                    </label>
                    <span class="text-gray-700">
                        Gymnastic
                    </span>
                </div>
            </div>
    </div>
</div>


<div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden">
    <!-- Colored Header Bar -->

    <!-- Form Content -->
    <div class="p-8">

            <!-- Upload File Design -->
            <div class="mb-6">
                <label class="block text-gray-800 font-medium mb-2">
                    Upload Quotation Document:
                </label>
                
                <div class="flex items-center justify-center w-full">
                    <label class="flex flex-col w-full h-32 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <div class="flex flex-col items-center justify-center pt-7">
                            <svg class="w-8 h-8 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6H16a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>
                            <p class="text-sm text-gray-500">Click to upload or drag & drop</p>
                            <p class="text-xs text-gray-400">PDF, PNG, JPG (max. 5MB)</p>
                        </div>
                        <input type="file" name="document" class="hidden" />
                    </label>
                </div>
            </div>


            <div class="mt-8 flex justify-end">
                <button type="submit"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                    Submit Quotation
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
