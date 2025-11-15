<x-app-layout>
    <form
        action="{{ route('register') }}"
        method="post"
        class="w-[400px] mx-auto p-6 my-16"
    >
        @csrf

        <h2 class="text-2xl font-semibold text-center mb-4">Crie sua conta</h2>
        <p class="text-center text-gray-500 mb-3">
            ou
            <a
                href="{{ route('login') }}"
                class="text-sm text-green-700 hover:text-green-600"
            >
                entre com uma conta existente
            </a>
        </p>

        <x-auth-session-status class="mb-4" :status="session('status')"/>

        <div class="mb-4">
            <x-input placeholder="Nome" type="text" name="name" :value="old('name')" />
        </div>
        <div class="mb-4">
            <x-input placeholder="Email" type="email" name="email" :value="old('email')" />
        </div>
        <div class="mb-4">
            <x-input placeholder="Senha" type="password" name="password"/>
        </div>
        <div class="mb-4">
            <x-input placeholder="Confirme a senha" type="password" name="password_confirmation"/>
        </div>

        <button
            class="btn-primary bg-emerald-500 hover:bg-emerald-600 active:bg-emerald-700 w-full"
        >
            Cadastrar
        </button>
    </form>
</x-app-layout>