window.addEventListener('load', async () => {
    // Fetch products from server
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'backend.php', true);
    xhr.onreadystatechange = function() {
      if (xhr.readyState === XMLHttpRequest.DONE) {
        if (xhr.status === 200) {
          const products = JSON.parse(xhr.responseText);
          const productList = document.getElementById('productList');
          products.forEach(product => {
            const li = document.createElement('li');
            li.textContent = `${product.name} - ${product.description} - $${product.price}`;
            productList.appendChild(li);
          });
        } else {
          console.error('Error:', xhr.responseText);
        }
      }
    };
    xhr.send();
  });
  