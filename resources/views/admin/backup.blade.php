@extends('layouts.app')

@section('title', 'Database Backup - Admin')

@section('content')
<div class="min-h-screen bg-gray-100 py-8">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('admin.super.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium mb-2 inline-flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Database Backup</h1>
            <p class="text-gray-600 mt-1">Manage database backups and restore points</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Create Backup -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-plus-circle text-green-500 mr-3"></i>
                            Create New Backup
                        </h2>
                    </div>
                    <div class="p-6">
                        <p class="text-gray-600 mb-4">Create a complete backup of the database including all tables and data.</p>
                        <div class="flex gap-4">
                            <button type="button" class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-3 rounded-lg transition flex items-center gap-2">
                                <i class="fas fa-database"></i> Create Full Backup
                            </button>
                            <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-lg transition flex items-center gap-2">
                                <i class="fas fa-file-export"></i> Export Users Only
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Backup History -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-lg font-semibold text-gray-900 flex items-center">
                            <i class="fas fa-history text-blue-500 mr-3"></i>
                            Backup History
                        </h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        <!-- Sample backup entries -->
                        <div class="p-4 hover:bg-gray-50 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check text-green-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">backup_{{ date('Y-m-d') }}_full.sql</p>
                                    <p class="text-sm text-gray-500">Full backup • 24.5 MB</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-500">{{ now()->format('M d, Y H:i') }}</span>
                                <button class="p-2 text-gray-400 hover:text-blue-600 transition" title="Download">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button class="p-2 text-gray-400 hover:text-green-600 transition" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                                <button class="p-2 text-gray-400 hover:text-red-600 transition" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        <div class="p-4 hover:bg-gray-50 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check text-green-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">backup_{{ date('Y-m-d', strtotime('-1 day')) }}_full.sql</p>
                                    <p class="text-sm text-gray-500">Full backup • 23.8 MB</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-500">{{ now()->subDay()->format('M d, Y H:i') }}</span>
                                <button class="p-2 text-gray-400 hover:text-blue-600 transition" title="Download">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button class="p-2 text-gray-400 hover:text-green-600 transition" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                                <button class="p-2 text-gray-400 hover:text-red-600 transition" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        <div class="p-4 hover:bg-gray-50 flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-check text-green-600"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-gray-900">backup_{{ date('Y-m-d', strtotime('-7 days')) }}_weekly.sql</p>
                                    <p class="text-sm text-gray-500">Weekly backup • 22.1 MB</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="text-sm text-gray-500">{{ now()->subDays(7)->format('M d, Y H:i') }}</span>
                                <button class="p-2 text-gray-400 hover:text-blue-600 transition" title="Download">
                                    <i class="fas fa-download"></i>
                                </button>
                                <button class="p-2 text-gray-400 hover:text-green-600 transition" title="Restore">
                                    <i class="fas fa-undo"></i>
                                </button>
                                <button class="p-2 text-gray-400 hover:text-red-600 transition" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Backup Settings -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Backup Settings</h3>
                    </div>
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Automatic Backups</label>
                            <select class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="daily">Daily</option>
                                <option value="weekly" selected>Weekly</option>
                                <option value="monthly">Monthly</option>
                                <option value="disabled">Disabled</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Retention Period</label>
                            <select class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="7">7 days</option>
                                <option value="30" selected>30 days</option>
                                <option value="90">90 days</option>
                                <option value="365">1 year</option>
                            </select>
                        </div>
                        <button type="button" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2 rounded-lg transition">
                            Save Settings
                        </button>
                    </div>
                </div>

                <!-- Storage Info -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Storage Usage</h3>
                    </div>
                    <div class="p-6">
                        <div class="mb-4">
                            <div class="flex justify-between text-sm mb-2">
                                <span class="text-gray-600">Used Space</span>
                                <span class="font-medium text-gray-900">70.4 MB / 1 GB</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: 7%"></div>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Full Backups</span>
                                <span class="text-gray-900">3 files</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-500">Last Backup</span>
                                <span class="text-gray-900">{{ now()->format('M d, H:i') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mt-1"></i>
                        <div>
                            <p class="font-medium text-yellow-800">Demo Mode</p>
                            <p class="text-sm text-yellow-700">Backup functionality is for demonstration purposes. Contact your system administrator for actual backup operations.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
