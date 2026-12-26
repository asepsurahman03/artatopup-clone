import './bootstrap';

// Format integer Rupiah matching Artatopup ("Rp. 1.576")
window.formatRupiah = function (num) {
    const n = Math.max(0, Math.round(Number(num) || 0));
    return 'Rp. ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
};
