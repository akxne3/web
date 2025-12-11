<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div style="min-height: 100vh; display: flex; flex-direction: column; background-color: #f7f7f7; font-family: 'Georgia', serif; color: #444;">
        <nav style="background-color: #ffffff; padding: 18px 30px; border-bottom: 1px solid #f0f0f0; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);">
            <div style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center;">
                <Link href="/" style="font-size: 1.8em; font-weight: 700; color: #F5A9B8; text-decoration: none; letter-spacing: 1px;">
                    Bloom Atelier
                </Link>
                <div style="display: flex; gap: 30px;">
                    <Link href="/" style="text-decoration: none; color: #777; font-weight: 500; transition: color 0.2s;">Home</Link>
                    <Link href="/products" style="text-decoration: none; color: #777; font-weight: 500; transition: color 0.2s;">Collections</Link>
                    <Link href="/about" style="text-decoration: none; color: #777; font-weight: 500; transition: color 0.2s;">Our Story</Link>
                    <Link href="/contact" style="text-decoration: none; color: #777; font-weight: 500; transition: color 0.2s;">Contact</Link>
                </div>
            </div>
        </nav>

        <main style="max-width: 1200px; margin: 40px auto; padding: 0 20px; flex-grow: 1; width: 100%;">
            <slot />
        </main>

        <footer style="background-color: #FADADD; padding: 25px; text-align: center; color: #666; font-size: 0.9em; border-top: 1px solid #FADADD;">
            <div style="max-width: 1200px; margin: 0 auto;">
                <p>&copy; {{ new Date().getFullYear() }} Bloom Atelier. Beautifully Crafted with Laravel & Vue.</p>
            </div>
        </footer>
    </div>
</template>