export const rupiah = (angka) => {
    return new Intl.NumberFormat("id-ID", {
        style: "currency",
        currency: "IDR",
        maximumFractionDigits: 0,
    }).format(angka ?? 0);
};

export const tanggal = (nilai) => {
    if (!nilai) return "-";

    return new Date(nilai).toLocaleDateString("id-ID", {
        day: "2-digit",
        month: "long",
        year: "numeric",
    });
};

export const tanggalWaktu = (nilai) => {
    if (!nilai) return "-";

    return new Date(nilai).toLocaleString("id-ID", {
        day: "2-digit",
        month: "short",
        year: "numeric",
        hour: "2-digit",
        minute: "2-digit",
    });
};
