// ============ DỮ LIỆU MÓN ĂN ============ //
let menuData = [];

// ============ HIỂN THỊ DANH SÁCH MÓN ============ //
const menuContainer = document.getElementById("menu-items");

function renderMenu(filter = "all") {
  menuContainer.innerHTML = "";

  const filteredData =
    filter === "all"
      ? menuData
      : menuData.filter((item) => item.category === filter);

  filteredData.forEach((item) => {
    const div = document.createElement("div");
    div.classList.add("menu-item");
    div.innerHTML = `
      <img src="${item.image || item.img}" alt="${
      item.name
    }" onerror="this.src='../img/img-monan/default.png'">
      <h3>${item.name}</h3>
      <p>${item.price.toLocaleString()} VND</p>
      <button onclick="addToCart(${item.id})">Chọn món</button> 
    `;
    menuContainer.appendChild(div);
  });
}
function removeCheckoutItem(id) {
  const index = cartData.findIndex((item) => item.id === id);
  if (index !== -1) {
    cartData.splice(index, 1); // Xóa 1 đơn vị
    localStorage.setItem("cart", JSON.stringify(cartData)); // Cập nhật localStorage
    renderCheckout(); // Render lại danh sách
  }
}

// ============ GIỎ HÀNG ============ //
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// Thêm món vào giỏ
function addToCart(id) {
  const item = menuData.find((menu) => menu.id === id);
  cart.push(item);
  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartUI();
}

// Xóa 1 đơn vị món
function removeSingleItem(id) {
  const index = cart.findIndex((item) => item.id === id);
  if (index !== -1) {
    cart.splice(index, 1); // Xóa 1 đơn vị
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartUI();
  }
}

// Cập nhật giao diện giỏ hàng
function updateCartUI() {
  const cartItems = document.getElementById("cart-items");
  const totalElement = document.getElementById("cart-total");

  cartItems.innerHTML = "";

  // Gom nhóm các món giống nhau
  const groupedCart = {};
  let totalPrice = 0;

  cart.forEach((item) => {
    if (!groupedCart[item.id]) {
      groupedCart[item.id] = { ...item, quantity: 1 };
    } else {
      groupedCart[item.id].quantity++;
    }
    totalPrice += item.price;
  });

  // Hiển thị món đã gom nhóm + nút xóa
  Object.values(groupedCart).forEach((groupedItem) => {
    const li = document.createElement("li");
    li.innerHTML = `
      <span>
        <strong>${groupedItem.name}</strong> x ${groupedItem.quantity} - 
        ${(groupedItem.price * groupedItem.quantity).toLocaleString()} VND
      </span>
      <button class="cart-remove" onclick="removeSingleItem(${
        groupedItem.id
      })">-</button>
    `;
    cartItems.appendChild(li);
  });

  // Cập nhật tổng cộng
  totalElement.textContent = totalPrice.toLocaleString();
}

// Chuyển tới trang checkout
function goToCheckout() {
  localStorage.setItem("cart", JSON.stringify(cart));
  window.location.href = "checkout.html";
}

// Gọi hàm để hiển thị giỏ ngay khi load trang
updateCartUI();

// ============ NAVBAR RESPONSIVE ============ //
document.getElementById("menu-toggle").addEventListener("click", function () {
  document.getElementById("nav-links").classList.toggle("active");
});

// ============ FILTER ============ //
const filterButtons = document.querySelectorAll(".filter-btn");
filterButtons.forEach((btn) => {
  btn.addEventListener("click", () => {
    filterButtons.forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");
    const category = btn.getAttribute("data-category");
    renderMenu(category);
  });
});

// ============ GỌI HÀM RENDER ============ //
fetch('../api/get_menu.php')
  .then(res => res.json())
  .then(res => {
    if (res.status === 'success') {
      menuData = res.data;
      renderMenu();
    }
  })
  .catch(err => console.error("Lỗi tải menu:", err));
