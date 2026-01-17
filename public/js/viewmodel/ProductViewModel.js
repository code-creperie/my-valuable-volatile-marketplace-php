// public/js/viewmodel/ProductViewModel.js

class ProductViewModel {
    constructor(apiUrl) {
        this.apiUrl = apiUrl;
        this._products = [];
        this._newProductName = '';
        this._newProductDescription = '';
        this._newProductPrice = '';
        this._subscribers = {};
    }

    subscribe(property, callback) {
        if (!this._subscribers[property]) {
            this._subscribers[property] = [];
        }
        this._subscribers[property].push(callback);
    }

    _notifySubscribers(property, value) {
        if (this._subscribers[property]) {
            this._subscribers[property].forEach(callback => callback(value));
        }
    }

    get products() {
        return this._products;
    }

    set products(value) {
        this._products = value;
        this._notifySubscribers('products', value);
    }

    get newProductName() {
        return this._newProductName;
    }

    set newProductName(value) {
        this._newProductName = value;
        this._notifySubscribers('newProductName', value);
    }

    get newProductDescription() {
        return this._newProductDescription;
    }

    set newProductDescription(value) {
        this._newProductDescription = value;
        this._notifySubscribers('newProductDescription', value);
    }

    get newProductPrice() {
        return this._newProductPrice;
    }

    set newProductPrice(value) {
        this._newProductPrice = value;
        this._notifySubscribers('newProductPrice', value);
    }

    async loadProducts() {
        try {
            const response = await fetch(this.apiUrl);
            const data = await response.json();
            this.products = data;
        } catch (error) {
            console.error('Error loading products:', error);
        }
    }

    async createProduct() {
        if (!this.newProductName || !this.newProductDescription || !this.newProductPrice) {
            alert('Please fill in all fields');
            return;
        }

        try {
            const response = await fetch(this.apiUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    name: this.newProductName,
                    description: this.newProductDescription,
                    price: parseFloat(this.newProductPrice)
                })
            });

            const newProduct = await response.json();
            this.products = [...this.products, newProduct];
            this.newProductName = '';
            this.newProductDescription = '';
            this.newProductPrice = '';
        } catch (error) {
            console.error('Error creating product:', error);
        }
    }
}