<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Produit</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .container { max-width: 600px; margin: 0 auto; }
        h1 { color: #333; }
        .product-info { background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .product-info p { margin: 10px 0; font-size: 16px; }
        .label { font-weight: bold; color: #555; }
        .btn { padding: 10px 20px; text-decoration: none; border-radius: 4px; margin-right: 10px; }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-secondary { background-color: #6c757d; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Détails du Produit</h1>
        
        <div class="product-info">
            <p><span class="label">ID:</span> {{ $product->id }}</p>
            <p><span class="label">Nom:</span> {{ $product->name }}</p>
            <p><span class="label">Prix:</span> {{ number_format($product->price, 2) }} €</p>
            <p><span class="label">Créé le:</span> {{ $product->created_at->format('d/m/Y H:i:s') }}</p>
            <p><span class="label">Modifié le:</span> {{ $product->updated_at->format('d/m/Y H:i:s') }}</p>
        </div>
        
        <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">Modifier</a>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
</body>
</html>
