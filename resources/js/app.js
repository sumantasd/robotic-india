import './bootstrap';
import Alpine from 'alpinejs';
import {
    createIcons,
    ArrowDown,
    ArrowRight,
    ArrowUp,
    ArrowUpRight,
    Award,
    Blender,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    CookingPot,
    Cpu,
    Download,
    Droplets,
    ExternalLink,
    FileBadge,
    Flame,
    Gauge,
    Gem,
    Hand,
    Handshake,
    Headphones,
    Heart,
    Home,
    Layers,
    Leaf,
    Lightbulb,
    LogIn,
    LogOut,
    Mail,
    MapPin,
    Menu,
    MessageSquareQuote,
    PackageCheck,
    Phone,
    Send,
    ShieldCheck,
    SlidersHorizontal,
    Sparkles,
    TrendingUp,
    Utensils,
    Waves,
    Wind,
    X,
    Zap,
} from 'lucide';

const usedIcons = {
    ArrowDown,
    ArrowRight,
    ArrowUp,
    ArrowUpRight,
    Award,
    Blender,
    CheckCircle2,
    ChevronDown,
    ChevronLeft,
    ChevronRight,
    CookingPot,
    Cpu,
    Download,
    Droplets,
    ExternalLink,
    FileBadge,
    Flame,
    Gauge,
    Gem,
    Hand,
    Handshake,
    Headphones,
    Heart,
    Home,
    Layers,
    Leaf,
    Lightbulb,
    LogIn,
    LogOut,
    Mail,
    MapPin,
    Menu,
    MessageSquareQuote,
    PackageCheck,
    Phone,
    Send,
    ShieldCheck,
    SlidersHorizontal,
    Sparkles,
    TrendingUp,
    Utensils,
    Waves,
    Wind,
    X,
    Zap,
};

window.Alpine = Alpine;
window.LucideIcons = { createIcons, icons: usedIcons };

Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons: usedIcons });

    const revealElements = document.querySelectorAll('.reveal');
    if (revealElements.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12 }
        );
        revealElements.forEach((el) => observer.observe(el));
    } else {
        revealElements.forEach((el) => el.classList.add('is-visible'));
    }
});
