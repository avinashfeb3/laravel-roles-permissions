<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Users / Edit User') }}
            </h2>
            <a href="{{ route('users.index') }}" class="bg-slate-700 text-sm rounded-md px-3 py-2 text-white">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        <div>
                            <label for="name" class="text-lg font-medium">Name</label>
                            <div class="my-2">
                                <input value="{{ old('name', $user->name) }}" type="text" name="name"
                                    class="border-gray-300 shadow-sm w-1/2 rounded-lg" placeholder="Enter User Name">
                                @error('name')
                                    <p class="text-red-400 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="text-lg font-medium">Email</label>
                                <div class="my-2">
                                    <input value="{{ old('email', $user->email) }}" type="text" name="email"
                                        class="border-gray-300 shadow-sm w-1/2 rounded-lg"
                                        placeholder="Enter User Email">
                                    @error('email')
                                        <p class="text-red-400 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            <div class="grid grid-cols-4 mb-2 mt-3 py-3">
                                @if ($roles->isNotEmpty())
                                    @foreach ($roles as $role)
                                        <div class="mb-2">
                                            
                                            <input {{ $hasRoles->contains($role->id) ? 'checked' : '' }} type="checkbox" class="rounded" name="roles[]"
                                                value="{{ $role->name }}" id="{{ $role->id }}">
                                            <label for="{{ $role->id }}">{{ $role->name }}</label>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <button
                                class="bg-slate-700 hover:bg-slate-500 text-sm rounded-md px-5 py-3 my-2 text-white">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
