<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>details auteurs</title>
</head>
<body>
    <h1>details auteurs</h1>
    @if($auteur->isEmpthy())
        <p>Aucun auteur trouvé.</p>
    @else
            <p>nom : {{ $auteur->nom }}</p>
            <p>prenom : {{ $auteur->prenom }}</p>
            <p>date de naissance : {{ $auteur->date_naissance }}</p>
    
        <h1> sa liste de livre </h1>
        @if($auteur->livres->isNotEmpty())
            @foreach($auteur->livres as $livre)
                <p>{{ $livre->titre }}</p>
            @endforeach
        @else
            <p>Aucun livre disponible.</p>
        @endif
    @endif    
</body>
</html>