<x-app-layout :title="'Modifier la salle '.$salle->nom_complet" eyebrow="Référentiel">
    <form method="POST" action="{{ route('admin.salles.update', $salle) }}" class="card card-pad max-w-3xl">
        @csrf @method('PUT')
        @include('admin.salles._form')
    </form>
</x-app-layout>
