<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Our Story" />
    <MainLayout>
        <div style="padding: 30px; background-color: white; border-radius: 12px; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);">
            <h1 style="font-size: 2.5em; margin-bottom: 30px; color: #333; border-bottom: 2px solid #FADADD; padding-bottom: 10px;">The Bloom Atelier Story</h1>
            
            <p style="margin-bottom: 20px; line-height: 1.8; color: #444;">
                Bloom Atelier was founded on the belief that every flower tells a story. We specialize in bringing sophisticated, European-inspired floral artistry to our clients. Our designers select only the freshest, most beautiful blooms to create arrangements that are truly one-of-a-kind.
            </p>
            
            <div style="margin-top: 30px; border-left: 5px solid #F5A9B8; padding-left: 20px; background-color: #fff8f8; padding: 15px; border-radius: 8px;">
                <h2 style="font-size: 1.5em; margin-bottom: 10px; color: #F5A9B8;">Our Commitment</h2>
                <ul style="list-style-type: none; padding-left: 0; color: #555; line-height: 1.8;">
                    <li>&#10003; <strong>Quality:</strong> Sourcing the freshest, most vibrant seasonal flowers.</li>
                    <li>&#10003; <strong>Artistry:</strong> Creative, hand-tied designs for maximum visual impact.</li>
                    <li>&#10003; <strong>Technology:</strong> Built on Laravel & Vue for a seamless online shopping experience.</li>
                </ul>
            </div>
        </div>
    </MainLayout>
</template>