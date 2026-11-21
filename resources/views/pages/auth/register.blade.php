<x-layouts::auth title="Регистрация">
    <div class="flex flex-col gap-6">
        <x-auth-header title="Регистрация в MedLine" description="Заполните данные, чтобы записываться к врачу" />

        <!-- Session Status -->
        <x-auth-session-status class="text-center" :status="session('status')" />

        <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-6">
            @csrf
            <flux:input
                name="firstname"
                :label="__('Фамилия')"
                :value="old('firstname')"
                type="text"
                required
                autofocus
                autocomplete="family-name"
            />
            <flux:input
                name="middlename"
                :label="__('Имя')"
                :value="old('middlename')"
                type="text"
                required
                autofocus
                autocomplete="given-name"
            />
            <flux:input
                name="lastname"
                :label="__('Отчество')"
                :value="old('lastname')"
                type="text"
                autofocus
                autocomplete="additional-name"
            />
            <flux:input
                name="tel"
                :label="__('Телефон')"
                :value="old('tel')"
                type="tel"
                autofocus
                required
                autocomplete="tel"
            />

            <flux:input
                name="login"
                :label="__('Логин')"
                :value="old('login')"
                type="text"
                autofocus
                required
                autocomplete="username"
            />

            <!-- Email Address -->
            <flux:input
                name="email"
                :label="__('Email')"
                :value="old('email')"
                type="email"
                required
                autocomplete="email"
                placeholder="email@example.com"
            />

            <!-- Password -->
            <flux:input
                name="password"
                :label="__('Пароль')"
                type="password"
                required
                autocomplete="new-password"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <!-- Confirm Password -->
            <flux:input
                name="password_confirmation"
                :label="__('Подтвердите пароль')"
                type="password"
                required
                autocomplete="new-password"
                passwordrules="{{ \Illuminate\Validation\Rules\Password::defaults()->toPasswordRulesString() }}"
                viewable
            />

            <div class="flex items-center justify-end">
                <flux:button type="submit" variant="primary" class="w-full" data-test="register-user-button">
                    {{ __('Создать аккаунт') }}
                </flux:button>
            </div>
        </form>

        <div class="space-x-1 rtl:space-x-reverse text-center text-sm text-zinc-600 dark:text-zinc-400">
            <span>{{ __('Уже есть аккаунт?') }}</span>
            <flux:link :href="route('login')" wire:navigate>{{ __('Войти') }}</flux:link>
        </div>
    </div>
</x-layouts::auth>
