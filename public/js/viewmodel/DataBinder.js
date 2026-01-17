// public/js/viewmodel/DataBinder.js

class DataBinder {
    constructor(viewModel) {
        this.viewModel = viewModel;
    }

    bindInput(inputElement, property) {
        // View -> ViewModel
        inputElement.addEventListener('input', (event) => {
            this.viewModel[property] = event.target.value;
        });

        // ViewModel -> View
        this.viewModel.subscribe(property, (newValue) => {
            if (inputElement.value !== newValue) {
                inputElement.value = newValue;
            }
        });

        // Initialize
        inputElement.value = this.viewModel[property] || '';
    }

    bindList(containerElement, property, renderItem) {
        this.viewModel.subscribe(property, (items) => {
            containerElement.innerHTML = '';
            if (items && items.length > 0) {
                items.forEach(item => {
                    const element = renderItem(item);
                    containerElement.appendChild(element);
                });
            }
        });
    }

    bindClick(buttonElement, methodName) {
        buttonElement.addEventListener('click', (event) => {
            event.preventDefault();
            this.viewModel[methodName]();
        });
    }
}