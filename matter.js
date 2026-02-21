let currentCategory = 'hero';
let cartCount = 0;
let isLoggedIn = false;
let cartItems = []; 

function addToCart(name, price) {
    // Add item to the array
    cartItems.push({ name: name, price: price });
    
    // Update the counter display
    document.getElementById('cart-count').innerText = cartItems.length;
    
    alert(name + " added to bag!");
}

function openCart() {
    const modal = document.getElementById('cart-modal');

    modal.style.display = 'block';

    // ALWAYS hide about when cart opens
    document.getElementById('about-content').style.display = 'none';
}

function processOrder() {
    // Collect customer info from the form
    const customerName = document.getElementById('name').value;
    const phone = document.getElementById('phone').value;

    if (customerName && phone) {
        alert("Order received for " + customerName + "! We will contact you at " + phone);
        // Reset everything after success
        cartItems = [];
        document.getElementById('cart-count').innerText = "0";
        location.reload(); 
    } else {
        alert("Please fill in your Name and Mobile Number to continue.");
    }
}

function updateTheme(type) {
    const container = document.getElementById('bg-container');
    const title = document.getElementById('title');
    const desc = document.getElementById('description');
    const img = document.getElementById('main-img');
    const cta = document.getElementById('cta-btn');

    document.getElementById('main-view').style.display = 'flex';
    document.getElementById('about-content').style.display = 'none';
    document.getElementById('collections-grid').style.display = 'none';
    title.style.display = 'block';
    desc.style.display = 'block';
    cta.style.display = 'block';
    cta.setAttribute("onclick", "showCollections()");


    if (type === 'mens') {
        currentCategory = 'mens';
        container.style.backgroundColor = "#f1c40f"; 
        title.innerHTML = "A UNIQUE <br> STYLE";
        img.src = "https://images.unsplash.com/photo-1488161628813-04466f872be2?w=500";
    } else if (type === 'womens') {
        currentCategory = 'womens';
        container.style.backgroundColor = "#9ab9a1";
        title.innerHTML = "EVERY DAY <br> STYLE";
        img.src = "womens_trousers.jpg";
    }
}

function showCollections() {

     document.getElementById('t1').innerHTML = "";  
    document.getElementById('t2').innerHTML = "";   
    document.getElementById('title').style.display = 'none';
    document.getElementById('description').style.display = 'none';
    document.getElementById('cta-btn').style.display = 'none';
    document.getElementById('collections-grid').style.display = 'grid';

    const sizeHTML = `<select class="size-sel"><option>S</option><option>M</option><option>L</option></select>`;
    
    if(currentCategory === 'mens') {
        document.getElementById('t1').innerHTML = `Business Casual<br><b>₹1,299</b> ${sizeHTML}<br><button class="add-to-cart" onclick="addToCart('Business Casual', 1299)">Add to Bag</button>`;
        document.getElementById('t2').innerHTML = `Summer Linen<br><b>₹999</b> ${sizeHTML}<br><button class="add-to-cart" onclick="addToCart('Summer Linen', 999)">Add to Bag</button>`;
    } else {
        document.getElementById('t1').innerHTML = `High-Rise Bootcut<br><b>₹542</b> ${sizeHTML}<br><button class="add-to-cart" onclick="addToCart('High-Rise Bootcut', 542)">Add to Bag</button>`;
        document.getElementById('t2').innerHTML = `Urban Chic<br><b>₹899</b> ${sizeHTML}<br><button class="add-to-cart" onclick="addToCart('Urban Chic', 899)">Add to Bag</button>`;
    }
}

function addToCart(name, price) {
    cartCount++;
    document.getElementById('cart-count').innerText = cartCount;
    alert(`${name} (₹${price}) added to bag!`);
}

function toggleAbout() {
   document.getElementById("main-view").style.display = "none";
   document.getElementById("about-content").style.display = "block";
}

function authenticateUser() {
    const email = document.getElementById('user-email').value;
    if(email.includes('@')) {
        isLoggedIn = true;
        document.getElementById('auth-section').style.display = 'none';
        document.getElementById('checkout-section').style.display = 'block';
    } else { alert("Enter valid email"); }
}

function processOrder() {
    const name = document.getElementById('addr-name').value;
    if(name) {
        console.log(`Order Notification Sent to Supplier: New Order from ${name}`);
        alert(`Order confirmed for ${name}! Payment integration redirecting...`);
        location.reload();
    }
}

function closeCart() { document.getElementById('cart-modal').style.display = 'none'; }
function goHome() { 
    document.getElementById('about-content').style.display = 'none';
    document.getElementById('main-view').style.display = 'flex';
 }
function showAdmin() { alert("Admin Panel: Viewing active orders and inventory..."); }