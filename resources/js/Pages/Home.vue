<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Home" />
    <MainLayout>
        <div style="
            padding: 30px; /* Reduced outer padding for aesthetic spacing around the content box */
            background-image: url('/hero-bg.jpg'); 
            background-size: cover;                      
            background-position: center;                 
            border-radius: 15px; 
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2); 
            min-height: 400px; /* Ensures the image is visible */
            display: flex;
            align-items: center; /* Vertically centers the inner content */
            justify-content: center; /* Horizontally centers the inner content */
        ">
            <div style="
                padding: 40px; 
                background-color: rgba(255, 255, 255, 0.85); /* Semi-transparent white background */
                border-radius: 10px; 
                text-align: center; 
                max-width: 700px;
                box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            ">
                <h1 style="font-size: 3em; margin-bottom: 15px; color: #F5A9B8; font-family: 'Playfair Display', serif; font-weight: 700;">
                    Welcome to Bloom Atelier
                </h1>
                <p style="font-size: 1.4em; color: #444; margin: 0 auto 30px;">
                    Where elegance blooms. Hand-curated floral designs for every season and celebration.
                </p>
                
                <Link href="/products" style="
                    display: inline-block; 
                    padding: 15px 35px; 
                    background-color: #F5A9B8; 
                    color: white; 
                    text-decoration: none; 
                    border-radius: 35px; 
                    font-weight: bold; 
                    font-size: 1.2em; 
                    transition: background-color 0.3s; 
                    box-shadow: 0 4px 10px rgba(245, 169, 184, 0.5);
                ">
                    Discover Our Collections
                </Link>
            </div>
        </div>
    </MainLayout>
</template>