let cart = JSON.parse(localStorage.getItem("cart")) || [];

function addToCart(productName, price) {
  let item = cart.find(p => p.name === productName);
  if (item) {
    item.quantity += 1;
  } else {
    cart.push({ name: productName, price: price, quantity: 1 });
  }
  localStorage.setItem("cart", JSON.stringify(cart));
  alert(productName + " added to cart!");
}
