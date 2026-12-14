<x-app-layout title="Ajouter une salle" eyebrow="Référentiel">
    <form method="POST" action="{{ route('admin.salles.store') }}" class="card card-pad max-w-3xl">
        @csrf
        @include('admin.salles._form')
    </form>
</x-app-layout>
