<x-layout doctitle="Editar Post {{ $post->title }}">
    <div class="container py-md-5 container--narrow">
      <livewire:editpost :post="$post"/>
    </div>
</x-layout>