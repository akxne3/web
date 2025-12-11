<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head } from '@inertiajs/vue3';

// Function to handle the hover effect (simulating :hover via events)
// This applies a subtle lift (transform) and shadow on hover
const handleHover = (event, isHovering) => {
    event.currentTarget.style.transition = 'all 0.3s ease';
    if (isHovering) {
        event.currentTarget.style.boxShadow = '0 10px 20px rgba(0, 0, 0, 0.15)';
        event.currentTarget.style.transform = 'translateY(-5px)';
    } else {
        event.currentTarget.style.boxShadow = '0 4px 8px rgba(0, 0, 0, 0.05)';
        event.currentTarget.style.transform = 'translateY(0)';
    }
};

</script>

<template>
    <Head title="Collections" />
    <MainLayout>
        <div style="padding: 30px; background-color: white; border-radius: 12px; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);">
            <h1 style="font-size: 2.5em; margin-bottom: 30px; color: #333; border-bottom: 2px solid #FADADD; padding-bottom: 10px;">Seasonal Flower Collections</h1>
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                
                <div 
                    @mouseover="handleHover($event, true)" 
                    @mouseout="handleHover($event, false)"
                    style="
                        padding: 0; 
                        border: 1px solid #FADADD; 
                        border-radius: 10px; 
                        background-color: #fff8f8;
                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05); /* Initial Shadow */
                        cursor: pointer;
                    "
                >
                    <img src="/bouquet1.jpg" alt="The Rosé Bouquet" style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px 10px 0 0;">
                    <div style="padding: 20px;">
                        <h2 style="font-size: 1.5em; color: #F5A9B8; margin-bottom: 10px;">The Rosé Bouquet</h2>
                        <p style="color: #666; margin-bottom: 15px;">Classic roses, peonies, and greenery, symbolizing romance and grace.</p>
                        <span style="font-weight: bold; color: #F5A9B8; font-size: 1.2em;">$65.00</span>
                    </div>
                </div>

                <div 
                    @mouseover="handleHover($event, true)" 
                    @mouseout="handleHover($event, false)"
                    style="
                        padding: 0; 
                        border: 1px solid #FADADD; 
                        border-radius: 10px; 
                        background-color: #fff8f8;
                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
                        cursor: pointer;
                    "
                >
                    <img src="/bouquet2.jpg" alt="The Pastel Dream" style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px 10px 0 0;">
                    <div style="padding: 20px;">
                        <h2 style="font-size: 1.5em; color: #F5A9B8; margin-bottom: 10px;">The Pastel Dream</h2>
                        <p style="color: #666; margin-bottom: 15px;">Delicate hydrangeas, lavender, and white lilies for a soft, airy aesthetic.</p>
                        <span style="font-weight: bold; color: #F5A9B8; font-size: 1.2em;">$80.00</span>
                    </div>
                </div>

                <div 
                    @mouseover="handleHover($event, true)" 
                    @mouseout="handleHover($event, false)"
                    style="
                        padding: 0; 
                        border: 1px solid #FADADD; 
                        border-radius: 10px; 
                        background-color: #fff8f8;
                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
                        cursor: pointer;
                    "
                >
                    <img src="/bouquet3.jpg" alt="Custom Event Florals" style="width: 100%; height: 250px; object-fit: cover; border-radius: 10px 10px 0 0;">
                    <div style="padding: 20px;">
                        <h2 style="font-size: 1.5em; color: #F5A9B8; margin-bottom: 10px;">Custom Event Florals</h2>
                        <p style="color: #666; margin-bottom: 15px;">Bespoke wedding and event services tailored to your venue and vision.</p>
                        <span style="font-weight: bold; color: #F5A9B8; font-size: 1.2em;">Inquire</span>
                    </div>
                </div>
                
            </div>
        </div>
    </MainLayout>
</template>