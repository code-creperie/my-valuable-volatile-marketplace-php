// public/js/app.js

document.addEventListener('DOMContentLoaded', async () => {
    // Create the ViewModel
    const viewModel = new ProductViewModel('/api/index.php');

    // Create the View and connect it to the ViewModel
    const view = new ProductView(viewModel);

    // Initialize bindings
    view.initialize();

    // Load initial data
    await viewModel.loadProducts();
});