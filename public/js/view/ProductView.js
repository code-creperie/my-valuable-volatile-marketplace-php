// public/js/view/ProductView.js

class ProductView {
    constructor(viewModel) {
        this.binder = new DataBinder(viewModel);
        
        // Get DOM element references
        this.productNameInput = document.getElementById('productName');
        this.productDescriptionInput = document.getElementById('productDescription');
        this.productPriceInput = document.getElementById('productPrice');
        this.createButton = document.getElementById('createButton');
        this.productListContainer = document.getElementById('productList');
    }

    renderProduct(product) {
        const div = document.createElement('div');
        div.className = 'product-card';
        
        let commentsHtml = '';
        if (product.comments && product.comments.length > 0) {
            commentsHtml = '<div><strong>Reviews:</strong>';
            product.comments.forEach(comment => {
                commentsHtml += `<div class="comment">- ${comment.author}: "${comment.text}"</div>`;
            });
            commentsHtml += '</div>';
        }

        div.innerHTML = `
            <h3>${product.name}</h3>
            <div>$${product.price.toFixed(2)}</div>
            <div>${product.description}</div>
            ${commentsHtml}
        `;
        return div;
    }

    initialize() {
        // Bind form inputs to ViewModel properties (two-way)
        this.binder.bindInput(this.productNameInput, 'newProductName');
        this.binder.bindInput(this.productDescriptionInput, 'newProductDescription');
        this.binder.bindInput(this.productPriceInput, 'newProductPrice');

        // Bind button to ViewModel command
        this.binder.bindClick(this.createButton, 'createProduct');

        // Bind product list to ViewModel array
        this.binder.bindList(
            this.productListContainer, 
            'products', 
            (product) => this.renderProduct(product)
        );
    }
}