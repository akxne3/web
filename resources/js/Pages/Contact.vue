<script setup>
import MainLayout from '@/Layouts/MainLayout.vue';
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Contact" />
    <MainLayout>
        <div style="padding: 30px; background-color: white; border-radius: 12px; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);">
            <h1 style="font-size: 2.5em; margin-bottom: 30px; color: #333; border-bottom: 2px solid #FADADD; padding-bottom: 10px;">Contact Our Studio</h1>
            
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px;">
                <div>
                    <h2 style="font-size: 1.5em; margin-bottom: 15px; color: #444;">Studio Details</h2>
                    <p style="margin-bottom: 10px; color: #555;">**Email:** <a href="mailto:studio@bloom-atelier.com" style="color: #F5A9B8;">studio@bloom-atelier.com</a></p>
                    <p style="margin-bottom: 10px; color: #555;">**Phone:** (555) BLOOM-123</p>
                    <p style="margin-bottom: 10px; color: #555;">**Address:** 456 Petal Lane, Flower City, FL 12345</p>
                    <p style="margin-top: 20px; font-weight: bold; color: #F5A9B8;">We look forward to crafting something beautiful for you.</p>
                </div>
                
                <div>
                    <h2 style="font-size: 1.5em; margin-bottom: 15px; color: #444;">Send a Custom Inquiry</h2>
                    <form style="display: flex; flex-direction: column; gap: 15px; padding: 20px; background-color: #fff8f8; border-radius: 8px;">
                        <input type="text" placeholder="Your Name" style="padding: 12px; border: 1px solid #FADADD; border-radius: 5px; font-size: 1em;">
                        <input type="email" placeholder="Your Email" style="padding: 12px; border: 1px solid #FADADD; border-radius: 5px; font-size: 1em;">
                        <textarea placeholder="Tell us about your event or request..." rows="4" style="padding: 12px; border: 1px solid #FADADD; border-radius: 5px; font-size: 1em;"></textarea>
                        <button type="submit" style="padding: 12px; background-color: #F5A9B8; color: white; border: none; border-radius: 30px; cursor: pointer; font-size: 1em; font-weight: bold; transition: background-color 0.3s;">
                            Send Inquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </MainLayout>
</template>