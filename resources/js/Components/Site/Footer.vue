<template>
    <footer class="pdt-footer">
        <div class="pdt-wrap">
            <div class="pdt-footer__top">
                <div>
                    <div class="pdt-footer__brand">
                        <img :src="`/storage/${profile.logo}`" alt="" height="72" loading="lazy" />
                        <div>
                            <strong>{{ profile.name }}</strong>
                            <small>Graduate Leadership Program Indonesia Timur</small>
                        </div>
                    </div>
                    <address v-if="profile.address" class="pdt-footer__address">{{ profile.address }}</address>
                </div>

                <nav aria-label="Navigasi footer">
                    <h2>Navigasi</h2>
                    <ul class="pdt-footer__list">
                        <li><Link href="/">Beranda</Link></li>
                        <li><Link href="/activities">Kegiatan Internal</Link></li>
                        <li><Link href="/programs">Program Amal</Link></li>
                        <li><Link href="/blogs">Cerita</Link></li>
                        <li><Link href="/galleries">Galeri</Link></li>
                    </ul>
                </nav>

                <div v-if="contacts.length">
                    <h2>Kontak</h2>
                    <ul class="pdt-footer__list">
                        <li v-for="contact in contacts" :key="contact.label">
                            <a :href="contact.href" target="_blank" rel="noopener">
                                <Icon :icon="contact.icon" aria-hidden="true" />
                                <span class="pdt-sr">{{ contact.label }}:</span>
                                {{ contact.text }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <p class="pdt-wordmark" aria-hidden="true">
                <span class="pdt-wordmark__outline">Pemimpin dari Timur</span>
                <span class="pdt-wordmark__fill">Pemimpin dari Timur</span>
            </p>

            <div class="pdt-footer__bottom">
                <p>© {{ year }} {{ profile.name }}. Hak cipta dilindungi.</p>
                <p class="pdt-footer__tags">
                    <span>#PemimpinDariTimur</span>
                    <span>#DariTimurUntukIndonesia</span>
                </p>
            </div>
        </div>
    </footer>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Icon } from '@iconify/vue';
import iconCamera from '@iconify-icons/solar/gallery-wide-linear';
import iconChat from '@iconify-icons/solar/chat-round-line-linear';
import iconLetter from '@iconify-icons/solar/letter-linear';
import iconPeople from '@iconify-icons/solar/users-group-rounded-linear';

const props = defineProps({
    profile: { type: Object, required: true },
});

const year = new Date().getFullYear();

// The profile form stores "-" for channels the foundation does not use.
const filled = (value) => typeof value === 'string' && value.trim() !== '' && value.trim() !== '-';

function formatWhatsapp(number) {
    if (!number.startsWith('62') || number.length < 10) return number;
    const main = number.slice(2);
    return `+62 ${main.slice(0, 3)} ${main.slice(3, 7)} ${main.slice(7)}`;
}

const contacts = computed(() => {
    const { instagram, facebook, whatsapp, email } = props.profile;
    const list = [];
    if (filled(instagram)) {
        list.push({ label: 'Instagram', text: `@${instagram}`, href: `https://instagram.com/${instagram}`, icon: iconCamera });
    }
    if (filled(facebook)) {
        list.push({ label: 'Facebook', text: facebook, href: `https://facebook.com/${facebook}`, icon: iconPeople });
    }
    if (filled(whatsapp)) {
        list.push({ label: 'WhatsApp', text: formatWhatsapp(whatsapp), href: `https://wa.me/${whatsapp}`, icon: iconChat });
    }
    if (filled(email)) {
        list.push({ label: 'Email', text: email, href: `mailto:${email}`, icon: iconLetter });
    }
    return list;
});
</script>
