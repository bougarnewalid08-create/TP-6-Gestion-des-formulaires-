<aside class="sidebar" style="width: 280px; background-color: #f8f9fa;">
    <div style="padding: 20px 0;">
        <h6 style="color: #999; font-size: 12px; font-weight: 600; letter-spacing: 1px; padding: 0 20px; margin-bottom: 15px; text-transform: uppercase;">
            Navigation
        </h6>
        <nav style="display: flex; flex-direction: column;">
            <a href="{{ route('home') }}" style="padding: 15px 20px; text-decoration: none; color: #333; border-bottom: 1px solid #e9ecef; font-size: 15px; transition: background-color 0.2s;">
                Accueil
            </a>
            <a href="{{ route('products.index') }}" style="padding: 15px 20px; text-decoration: none; color: #333; border-bottom: 1px solid #e9ecef; font-size: 15px; transition: background-color 0.2s;">
                Produits
            </a>
            <a href="{{ route('about') }}" style="padding: 15px 20px; text-decoration: none; color: #333; border-bottom: 1px solid #e9ecef; font-size: 15px; transition: background-color 0.2s;">
                À propos
            </a>
            <a href="{{ route('contact') }}" style="padding: 15px 20px; text-decoration: none; color: #333; font-size: 15px; transition: background-color 0.2s;">
                Contact
            </a>
        </nav>
    </div>
</aside>

<style>
    .sidebar a:hover {
        background-color: #e9ecef;
    }
</style>