<x-layout>  
    <x-slot:title>
        Profile
    </x-slot:title>

    <div class="max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold mt-8">Profile</h1>

        <!-- Profile Form -->
        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <form method="POST" action="/profile/{{ $user->id }}">
                    @csrf
                    @method('PATCH')
                    <div class="flex items-center justify-between">
                        @if($user)
                            <div class="avatar">
                                <div class="size-14 rounded-full">
                                    <img src="https://avatars.laravel.cloud/{{ urlencode($user->email) }}"
                                        alt="{{ $user->name }}'s avatar"
                                        class="rounded-full" />
                                </div>
                            </div>
                        @else
                            <div class="avatar placeholder">
                                <div class="size-14 rounded-full">
                                    <img src="https://avatars.laravel.cloud/f61123d5-0b27-434c-a4ae-c653c7fc9ed6?vibe=stealth"
                                    alt="Anonymous User"
                                    class="rounded-full" />
                                </div>
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary btn-sm">
                            Save profile
                        </button>
                    </div>

                    <div class="flex gap-4 w-full my-4">
                        <div class="flex flex-col flex-1 gap-2">
                            <label class="text-lg text-black/80 font-bold" for="name">Name</label>
                            <input
                                class="input input-bordered @error('name') input-error @enderror"
                                name="name"
                                type="text"
                                value={{ $user->name }}
                            >
                            @error('name')
                                <div class="label mb-2">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                        <div class="flex flex-col flex-1 gap-2">
                            <label class="text-lg text-black/80 font-bold" for="email">Email</label>
                            <input
                                class="input input-bordered @error('email') input-error @enderror"
                                name="email"
                                type="text"
                                value={{ $user->email }}
                            >
                            @error('email')
                                <div class="label mb-2">
                                    <span class="label-text-alt text-error">{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>

                    <p class="text-lg text-black/80 font-bold mb-2">Change password</p>
                    <div class="flex gap-4 w-full">
                        <label class="flex-1 floating-label">
                            <input type="password"
                                   name="password"
                                   placeholder="••••••••"
                                   class="input input-bordered @error('password') input-error @enderror"
                            >
                            <span>Password</span>
                        </label>

                        <label class="flex-1 floating-label">
                            <input type="password"
                                   name="password_confirmation"
                                   placeholder="••••••••"
                                   class="input input-bordered @error('password') input-error @enderror"
                            >
                            <span>Confirm Password</span>
                        </label>
                    </div>
                    @error('password')
                        <div class="label -mt-4 mb-2">
                            <span class="label-text-alt text-error">{{ $message }}</span>
                        </div>
                    @enderror
                </form>
            </div>
        </div>
    </div>
</x-layout>