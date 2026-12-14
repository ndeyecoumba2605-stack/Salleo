<x-app-layout title="Mon profil" eyebrow="Compte" subtitle="Vos informations personnelles et votre sécurité.">
    <div class="max-w-2xl space-y-6">
        <div class="card card-pad">@include('profile.partials.update-profile-information-form')</div>
        <div class="card card-pad">@include('profile.partials.update-password-form')</div>
        <div class="card card-pad">@include('profile.partials.delete-user-form')</div>
    </div>
</x-app-layout>
