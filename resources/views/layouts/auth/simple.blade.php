<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body style="background: linear-gradient(135deg, #153594 0%, #334eac 100%) !important; min-height: 100vh;">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="login-box">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-medium" wire:navigate>
                    <span class="flex items-center justify-center rounded-md mb-1"
                        style="width: 140px; height: 140px;">
                        {{-- ถ้า .login-box เป็นการ์ดสีขาว ใช้ #153594
                             ถ้า .login-box โปร่งใส (โลโก้อยู่บนพื้นน้ำเงินตรง ๆ) เปลี่ยนเป็น #ffffff --}}
                        <x-app-logo-icon class="fill-current"
                                        style="width: 140px; height: 140px; color: #153594;" />
                    </span>
                    <span class="sr-only">{{ config('app.name', 'Laravel') }}</span>
                </a>
                <div class="flex flex-col gap-6">
                    {{ $slot }}
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>