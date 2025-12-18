<x-layout>

    <main class="container my-5">
        <section class="row">
            @foreach ($posts as $post)
              <article class="col-12 col-md-4">
                   <x-card :post="$post" />
              </article>
            @endforeach
            
        </section>
    </main>

</x-layout>