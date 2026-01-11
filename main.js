// ========================= GLOBAL VARIABLES =========================
let cart = [];
const listItemsContainer = document.getElementById('listItems');
const totalBelanja = document.getElementById('totalBelanja');
const cartPopup = document.getElementById('cartPopup');
const openCartBtn = document.getElementById('openCartBtn');
const closeCartBtn = document.getElementById('closeCartBtn');

// ========================= UTILITY FUNCTIONS =========================
function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID').format(number);
}

function showNotification(message, type = 'info') {
    // Simple notification system
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 5px;
        color: white;
        font-weight: bold;
        z-index: 10000;
        animation: slideIn 0.3s ease;
    `;
    
    if (type === 'success') {
        notification.style.background = '#28a745';
    } else if (type === 'error') {
        notification.style.background = '#dc3545';
    } else {
        notification.style.background = '#17a2b8';
    }
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

// ========================= FILTER MENU =========================
const filterBtns = document.querySelectorAll('.filter-btn');
const cards = document.querySelectorAll('.card');

filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.dataset.filter;
        cards.forEach(card => {
            if (filter === 'all' || card.classList.contains(filter)) {
                card.style.display = 'block';
                card.style.animation = 'fadeInUp 0.3s ease';
            } else {
                card.style.display = 'none';
            }
        });
    });
});

// ========================= CART FUNCTIONS =========================
function openCart() {
    if (cartPopup) {
        cartPopup.style.display = 'flex';
        updateCart();
        console.log('Cart opened');
    } else {
        console.error('Cart popup not found');
    }
}

function closeCart() {
    if (cartPopup) {
        cartPopup.style.display = 'none';
        console.log('Cart closed');
    } else {
        console.error('Cart popup not found');
    }
}

function updateCart() {
    const cartItemsContainer = document.getElementById('cartItems');
    const cartTotal = document.getElementById('cartTotal');

    if (!cartItemsContainer || !cartTotal) {
        console.error('Cart elements not found');
        return;
    }

    cartItemsContainer.innerHTML = '';
    let total = 0;

    if (cart.length === 0) {
        cartItemsContainer.innerHTML = '<p style="text-align: center; color: #999; padding: 20px;">Keranjang kosong</p>';
    } else {
        cart.forEach(item => {
            const subtotal = item.harga * item.jumlah;
            total += subtotal;

            const div = document.createElement('div');
            div.classList.add('cart-item');
            div.innerHTML = `
              <div class="cart-item-info">
                <span class="item-name">${item.nama}</span>
                <span class="item-qty">x${item.jumlah}</span>
                <span class="item-price">Rp ${formatRupiah(subtotal)}</span>
              </div>
            `;
            cartItemsContainer.appendChild(div);
        });
    }

    cartTotal.textContent = formatRupiah(total);
}

function updateCartBadge() {
    const totalItems = cart.reduce((sum, item) => sum + item.jumlah, 0);
    if (openCartBtn) {
        if (totalItems > 0) {
            openCartBtn.setAttribute('data-count', totalItems);
        } else {
            openCartBtn.removeAttribute('data-count');
        }
    }
}

function updateListBelanja() {
    if (!listItemsContainer || !totalBelanja) {
        console.error('List elements not found');
        return;
    }

    listItemsContainer.innerHTML = '';
    let total = 0;

    cart.forEach(item => {
        const subtotal = item.harga * item.jumlah;
        total += subtotal;

        const div = document.createElement('div');
        div.classList.add('item-list');
        div.innerHTML = `<span>${item.nama} x ${item.jumlah}</span> = Rp ${formatRupiah(subtotal)}`;
        listItemsContainer.appendChild(div);
    });

    totalBelanja.textContent = formatRupiah(total);
    updateCart(); // Sync with cart popup
    updateCartBadge(); // Update cart badge
}

// ========================= CART ITEM MANAGEMENT =========================
function updateCartItem(id, nama, harga, jumlah) {
    const index = cart.findIndex(i => i.id === id);

    if (jumlah === 0) {
        if (index !== -1) {
            cart.splice(index, 1);
        }
    } else {
        if (index !== -1) {
            cart[index].jumlah = jumlah;
        } else {
            cart.push({ id, nama, harga, jumlah });
        }
    }

    updateListBelanja();
    console.log('Cart updated:', cart);
}

// ========================= INITIALIZE CARDS =========================
function initializeCards() {
    cards.forEach(card => {
        const id = card.dataset.id;
        const nama = card.dataset.nama;
        const harga = parseInt(card.dataset.harga);

        if (!id || !nama || !harga) {
            console.error('Card missing data attributes:', card);
            return;
        }

        // Create quantity control
        const btnBox = document.createElement('div');
        btnBox.classList.add('jumlah-control');
        btnBox.innerHTML = `
            <button class="minus" type="button">-</button>
            <input type="number" min="0" value="0" max="99">
            <button class="plus" type="button">+</button>
        `;

        card.appendChild(btnBox);

        const input = btnBox.querySelector('input');
        const minus = btnBox.querySelector('.minus');
        const plus = btnBox.querySelector('.plus');

        // Event listeners for quantity control
        minus.addEventListener('click', (e) => {
            e.preventDefault();
            const currentValue = parseInt(input.value) || 0;
            const newValue = Math.max(0, currentValue - 1);
            input.value = newValue;
            updateCartItem(id, nama, harga, newValue);
        });

        plus.addEventListener('click', (e) => {
            e.preventDefault();
            const currentValue = parseInt(input.value) || 0;
            const newValue = Math.min(99, currentValue + 1);
            input.value = newValue;
            updateCartItem(id, nama, harga, newValue);
        });

        input.addEventListener('input', (e) => {
            const value = Math.max(0, Math.min(99, parseInt(e.target.value) || 0));
            e.target.value = value;
            updateCartItem(id, nama, harga, value);
        });

        // Add to cart button
        const addBtn = card.querySelector('.add-to-cart');
        if (addBtn) {
            addBtn.addEventListener('click', (e) => {
                e.preventDefault();
                const currentValue = parseInt(input.value) || 0;
                const newValue = currentValue + 1;
                input.value = newValue;
                updateCartItem(id, nama, harga, newValue);
                showNotification(`${nama} ditambahkan ke keranjang!`, 'success');
                openCart();
            });
        }
    });
}

// ========================= EVENT LISTENERS =========================
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM loaded, initializing...');
    
    // Initialize cards
    initializeCards();
    
    // Cart popup events
    if (openCartBtn) {
        openCartBtn.addEventListener('click', openCart);
    } else {
        console.error('Open cart button not found');
    }

    if (closeCartBtn) {
        closeCartBtn.addEventListener('click', closeCart);
    } else {
        console.error('Close cart button not found');
    }

    // Close cart when clicking outside
    if (cartPopup) {
        cartPopup.addEventListener('click', (e) => {
            if (e.target === cartPopup) {
                closeCart();
            }
        });
    }

    // Checkout buttons
    const checkoutBtn = document.getElementById('checkoutBtn');
    const checkoutBtnPopup = document.getElementById('checkoutBtnPopup');
    
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', handleCheckout);
    }
    
    if (checkoutBtnPopup) {
        checkoutBtnPopup.addEventListener('click', handleCheckout);
    }
    
    // PDF & Print buttons
    const generatePDFBtn = document.getElementById('generatePDFBtn');
    const generatePDFBtnList = document.getElementById('generatePDFBtnList');
    const printReceiptBtn = document.getElementById('printReceiptBtn');
    const printReceiptBtnList = document.getElementById('printReceiptBtnList');
    
    if (generatePDFBtn) {
        generatePDFBtn.addEventListener('click', generatePDF);
    }
    
    if (generatePDFBtnList) {
        generatePDFBtnList.addEventListener('click', generatePDF);
    }
    
    if (printReceiptBtn) {
        printReceiptBtn.addEventListener('click', printReceipt);
    }
    
    if (printReceiptBtnList) {
        printReceiptBtnList.addEventListener('click', printReceipt);
    }
    
    console.log('Initialization complete');
});

// ========================= CHECKOUT =========================
function handleCheckout() {
    const finalCart = cart.filter(item => Number(item.jumlah) && Number(item.jumlah) > 0);

    console.log("FINAL CART SAAT CHECKOUT:", finalCart);

    if (finalCart.length === 0) {
        showNotification("Keranjang kosong", 'error');
        return;
    }

    const namaPemesan = prompt("Masukkan nama Anda:");
    const telpPemesan = prompt("Masukkan nomor telepon:");

    if (!namaPemesan || !telpPemesan) {
        showNotification("Harap isi data pemesan!", 'error');
        return;
    }

    // Show loading
    showNotification("Memproses pesanan...", 'info');

    fetch('PHP/checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            namaPemesan,
            telpPemesan,
            cart: finalCart
        })
    })
    .then(res => res.text())
    .then(res => {
        showNotification(res, 'success');
        cart = [];
        
        // Reset all quantity inputs
        document.querySelectorAll('.jumlah-control input').forEach(input => {
            input.value = 0;
        });
        
        updateCart();
        updateListBelanja();
        closeCart();
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan saat checkout', 'error');
    });
}

// ========================= PDF GENERATION =========================
function generatePDF() {
    const finalCart = cart.filter(item => Number(item.jumlah) && Number(item.jumlah) > 0);

    if (finalCart.length === 0) {
        showNotification("Keranjang kosong, tidak bisa generate PDF", 'error');
        return;
    }

    const customerName = prompt("Masukkan nama untuk invoice:") || "Customer";
    const customerPhone = prompt("Masukkan nomor telepon:") || "-";

    if (!customerName.trim()) {
        showNotification("Nama harus diisi untuk generate PDF", 'error');
        return;
    }

    // Show loading
    showNotification("Generating PDF...", 'info');

    // Method 1: Using simple HTML to PDF (recommended)
    generatePDFSimple(finalCart, customerName, customerPhone);
}

function generatePDFSimple(cartData, customerName, customerPhone) {
    // Create form untuk POST data
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'PHP/generate_pdf_simple.php';
    form.target = '_blank'; // Open in new tab
    form.style.display = 'none';

    // Add data sebagai hidden input
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'data';
    input.value = JSON.stringify({
        cart: cartData,
        customerName: customerName,
        customerPhone: customerPhone
    });

    form.appendChild(input);
    document.body.appendChild(form);
    
    // Submit form
    form.submit();
    
    // Remove form
    document.body.removeChild(form);
    
    showNotification("PDF berhasil di-generate!", 'success');
}

// Alternative method using fetch (for TCPDF version)
function generatePDFAdvanced(cartData, customerName, customerPhone) {
    fetch('PHP/generate_pdf.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            cart: cartData,
            customerName: customerName,
            customerPhone: customerPhone
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.blob();
    })
    .then(blob => {
        // Create download link
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.style.display = 'none';
        a.href = url;
        a.download = `Invoice_${new Date().getTime()}.pdf`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        document.body.removeChild(a);
        
        showNotification("PDF berhasil didownload!", 'success');
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Gagal generate PDF: ' + error.message, 'error');
    });
}

// ========================= PRINT RECEIPT =========================
function printReceipt() {
    const finalCart = cart.filter(item => Number(item.jumlah) && Number(item.jumlah) > 0);

    if (finalCart.length === 0) {
        showNotification("Keranjang kosong, tidak bisa print", 'error');
        return;
    }

    const customerName = prompt("Masukkan nama untuk receipt:") || "Customer";
    
    // Create print window
    const printWindow = window.open('', '_blank');
    const printContent = generateReceiptHTML(finalCart, customerName);
    
    printWindow.document.write(printContent);
    printWindow.document.close();
    
    // Auto print
    printWindow.onload = function() {
        printWindow.print();
        printWindow.close();
    };
    
    showNotification("Receipt berhasil di-print!", 'success');
}

function generateReceiptHTML(cartData, customerName) {
    let total = 0;
    let itemsHTML = '';
    
    cartData.forEach((item, index) => {
        const subtotal = item.harga * item.jumlah;
        total += subtotal;
        
        itemsHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.nama}</td>
                <td>${item.jumlah}</td>
                <td>Rp ${formatRupiah(item.harga)}</td>
                <td>Rp ${formatRupiah(subtotal)}</td>
            </tr>
        `;
    });

    return `
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Receipt - Coffee Shop</title>
            <style>
                body {
                    font-family: 'Courier New', monospace;
                    margin: 20px;
                    font-size: 12px;
                    line-height: 1.4;
                }
                .receipt {
                    max-width: 300px;
                    margin: 0 auto;
                    border: 2px dashed #333;
                    padding: 20px;
                }
                .header {
                    text-align: center;
                    margin-bottom: 20px;
                    border-bottom: 1px dashed #333;
                    padding-bottom: 10px;
                }
                .header h1 {
                    margin: 0;
                    font-size: 18px;
                }
                .info {
                    margin: 10px 0;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 15px 0;
                }
                th, td {
                    padding: 5px 2px;
                    text-align: left;
                    border-bottom: 1px dotted #333;
                }
                th {
                    font-weight: bold;
                }
                .total {
                    border-top: 2px solid #333;
                    font-weight: bold;
                    font-size: 14px;
                }
                .footer {
                    text-align: center;
                    margin-top: 20px;
                    border-top: 1px dashed #333;
                    padding-top: 10px;
                    font-size: 10px;
                }
                @media print {
                    body { margin: 0; }
                    .receipt { border: none; }
                }
            </style>
        </head>
        <body>
            <div class="receipt">
                <div class="header">
                    <h1>COFFEE SHOP</h1>
                    <p>Receipt</p>
                </div>
                
                <div class="info">
                    <p><strong>No:</strong> ${Date.now()}</p>
                    <p><strong>Tanggal:</strong> ${new Date().toLocaleString('id-ID')}</p>
                    <p><strong>Nama:</strong> ${customerName}</p>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Item</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${itemsHTML}
                        <tr class="total">
                            <td colspan="4"><strong>TOTAL:</strong></td>
                            <td><strong>Rp ${formatRupiah(total)}</strong></td>
                        </tr>
                    </tbody>
                </table>
                
                <div class="footer">
                    <p>Terima kasih!</p>
                    <p>Coffee Shop</p>
                    <p>Buka: 16.00 - 23.00 WIB</p>
                </div>
            </div>
        </body>
        </html>
    `;
}
document.addEventListener('keydown', function(e) {
    // ESC to close cart
    if (e.key === 'Escape' && cartPopup && cartPopup.style.display === 'flex') {
        closeCart();
    }
    
    // Ctrl+Shift+C to open cart
    if (e.ctrlKey && e.shiftKey && e.key === 'C') {
        e.preventDefault();
        openCart();
    }
});

console.log('Main.js loaded successfully');
