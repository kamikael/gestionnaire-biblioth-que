<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>details lecteurs</title>
</head>
<body>
    
    <h1>details lecteurs</h1>
    @if($lecteur->isEmpthy())
        <p>Aucun lecteur trouvé.</p>
    @else
            <p>nom : {{ $lecteur->nom }}</p>
            <p>prenom : {{ $lecteur->prenom }}</p>
            <p>date de naissance : {{ $lecteur->date_naissance }}</p>
    
        <h1> sa liste de livre emprunté </h1>
        @if($lecteur->emprunts->isNotEmpty())
            @foreach($lecteur->emprunts as $emprunt)
                <p>{{ $emprunt->livre->titre }}</p>
            @endforeach
        @else
            <p>Aucun livre emprunté.</p>
        @endif
    @endif
</body>
</html>