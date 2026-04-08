<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>detail categories</title>
</head>
<body>
    
    <h1>{{ $categorie->nom }}</h1>
    <p>{{ $categorie->description }}</p>
    <h2>Livres de cette catégorie</h2>
    @if($categorie->livres->isNotEmpty())
        <ul>
            @foreach($categorie->livres as $livre)
                <li>{{ $livre->titre }}</li>
            @endforeach
        </ul>
    @else
        <p>Aucun livre disponible pour cette catégorie.</p>
    @endif
    
</body>
</html>