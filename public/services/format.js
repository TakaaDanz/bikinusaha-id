function formatCurrency(amount, currency = "IDR", locale = "id-ID") {
    return new Intl.NumberFormat(locale, {
        style: "currency",
        currency: currency,
        minimumFractionDigits: 0,
    }).format(amount);
}

// Contoh Penggunaan:
// console.log(formatCurrency(150000)); // Rp150.000
// console.log(formatCurrency(150000, "USD", "en-US")); // $150,000
// console.log(formatCurrency(150000, "EUR", "de-DE")); // 150.000 €

function formatDate(date, format = "full", locale = "id-ID") {
    const options = {
        short: { year: "numeric", month: "short", day: "numeric" }, // 19 Feb 2025
        medium: { year: "numeric", month: "long", day: "numeric" }, // 19 Februari 2025
        full: { weekday: "long", year: "numeric", month: "long", day: "numeric" } // Rabu, 19 Februari 2025
    };
    return new Date(date).toLocaleDateString(locale, options[format]);
}

// // Contoh Penggunaan:
// console.log(formatDate("2025-02-19", "short")); // 19 Feb 2025
// console.log(formatDate("2025-02-19", "medium")); // 19 Februari 2025
// console.log(formatDate("2025-02-19", "full")); // Rabu, 19 Februari 2025

function formatTime(date, locale = "id-ID") {
    return new Date(date).toLocaleTimeString(locale, {
        hour: "2-digit",
        minute: "2-digit",
        second: "2-digit",
        hour12: false
    });
}

// // Contoh Penggunaan:
// console.log(formatTime("2025-02-19T14:35:00")); // 14:35:00
// console.log(formatTime("2025-02-19T02:35:00", "en-US")); // 02:35:00

function formatNumber(number, locale = "id-ID") {
    return new Intl.NumberFormat(locale).format(number);
}

// // Contoh Penggunaan:
// console.log(formatNumber(1234567)); // 1.234.567
// console.log(formatNumber(1234567, "en-US")); // 1,234,567


function formatPercentage(value, decimal = 2, locale = "id-ID") {
    return new Intl.NumberFormat(locale, {
        style: "percent",
        minimumFractionDigits: decimal
    }).format(value / 100);
}

// // Contoh Penggunaan:
// console.log(formatPercentage(50)); // 50%
// console.log(formatPercentage(25.678, 1)); // 25,7%

function formatPhoneNumber(number) {
    return number.replace(/(\d{4})(\d{4})(\d+)/, "$1-$2-$3");
}

// // Contoh Penggunaan:
// console.log(formatPhoneNumber("081234567890")); // 0812-3456-7890


function capitalizeWords(text) {
    return text.replace(/\b\w/g, (char) => char.toUpperCase());
}

// // Contoh Penggunaan:
// console.log(capitalizeWords("hello world")); // Hello World


function timeAgo(date) {
    const seconds = Math.floor((new Date() - new Date(date)) / 1000);
    const intervals = {
        year: 31536000,
        month: 2592000,
        week: 604800,
        day: 86400,
        hour: 3600,
        minute: 60,
    };

    for (const key in intervals) {
        const interval = Math.floor(seconds / intervals[key]);
        if (interval >= 1) {
            return `${interval} ${key}${interval > 1 ? "s" : ""} ago`;
        }
    }
    return "just now";
}

// Contoh Penggunaan:
// console.log(timeAgo("2024-02-18T14:00:00")); // 1 day ago
// console.log(timeAgo("2023-02-19T14:00:00")); // 1 year ago


function timeAgo(date) {
    const seconds = Math.floor((new Date() - new Date(date)) / 1000);
    const intervals = {
        year: 31536000,
        month: 2592000,
        week: 604800,
        day: 86400,
        hour: 3600,
        minute: 60,
    };

    for (const key in intervals) {
        const interval = Math.floor(seconds / intervals[key]);
        if (interval >= 1) {
            return `${interval} ${key}${interval > 1 ? "s" : ""} ago`;
        }
    }
    return "just now";
}

// // Contoh Penggunaan:
// console.log(timeAgo("2024-02-18T14:00:00")); // 1 day ago
// console.log(timeAgo("2023-02-19T14:00:00")); // 1 year ago

function slugify(text) {
    return text.toLowerCase()
        .replace(/\s+/g, "-") // Ganti spasi dengan "-"
        .replace(/[^\w\-]+/g, "") // Hapus karakter spesial
        .replace(/\-\-+/g, "-") // Ganti "--" menjadi "-"
        .replace(/^-+|-+$/g, ""); // Hapus "-" di awal & akhir
}

// // Contoh Penggunaan:
// console.log(slugify("Hello World! Special @ characters?")); // hello-world-special-characters

function formatDuration(seconds) {
    const hours = Math.floor(seconds / 3600);
    const minutes = Math.floor((seconds % 3600) / 60);
    return `${hours}h ${minutes}m`;
}

// // Contoh Penggunaan:
// console.log(formatDuration(7260)); // 2h 1m
// console.log(formatDuration(3600)); // 1h 0m
