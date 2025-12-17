@props(['article'])


   
 
                <!-- Item 1 -->
                <article class="grid-article">
                    <h4>{{ $article->titre }}</h4>
                    <div class="article-meta-small">Par Sweety Lana • MISE A JOUR LE 17 DECEMBRE 2025</div>
@if($article->image)
                    <div class="grid-image">
                        <img src="{{asset('storage/' . $article->image)}}" alt="Disco">
                    </div>
                    @endif
                    <p class="sidebar-excerpt"> {{ $article->resume }}</p>
                    <a href="{{route('article.show', $article->id)}}" class="read-more-small">Continuer vers la suite ➝</a>
                </article>

                