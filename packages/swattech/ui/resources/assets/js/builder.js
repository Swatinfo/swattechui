/**
 * SwatTechUI Builder JavaScript
 * Handles drag and drop functionality, component properties, and file generation
 */

// Initialize the builder when the DOM is ready
document.addEventListener('DOMContentLoaded', function () {
    const builderCanvas = document.getElementById('builder-canvas');
    const componentItems = document.querySelectorAll('.component-item');
    const propertiesPanel = document.getElementById('properties-panel');
    const generateBtn = document.getElementById('generate-btn');
    const clearCanvasBtn = document.getElementById('clear-canvas');

    let selectedComponent = null;
    let componentCounter = 0;

    // Initialize drag and drop functionality
    initDragAndDrop();

    // Initialize the generate button click event
    initGenerateButton();

    // Initialize the clear canvas button click event
    initClearCanvasButton();

    /**
     * Initialize drag and drop functionality
     */
    function initDragAndDrop() {
        // Make component items draggable
        componentItems.forEach(item => {
            item.addEventListener('dragstart', handleDragStart);
        });

        // Configure the canvas to accept dropped components
        builderCanvas.addEventListener('dragover', handleDragOver);
        builderCanvas.addEventListener('drop', handleDrop);
    }

    /**
     * Handle the start of dragging a component
     * @param {DragEvent} event - The drag event
     */
    function handleDragStart(event) {
        const componentType = event.target.getAttribute('data-type');
        event.dataTransfer.setData('text/plain', componentType);
    }

    /**
     * Handle dragover event on the canvas
     * @param {DragEvent} event - The drag event
     */
    function handleDragOver(event) {
        event.preventDefault();
    }

    /**
     * Handle drop event on the canvas
     * @param {DragEvent} event - The drag event
     */
    function handleDrop(event) {
        event.preventDefault();

        // Remove placeholder if present
        const placeholder = builderCanvas.querySelector('.canvas-placeholder');
        if (placeholder) {
            placeholder.remove();
        }

        const componentType = event.dataTransfer.getData('text/plain');
        const newComponent = createComponent(componentType);

        builderCanvas.appendChild(newComponent);

        // Select the newly created component
        selectComponent(newComponent);
    }

    /**
     * Create a new component element
     * @param {string} type - The type of component to create
     * @returns {HTMLElement} - The created component element
     */
    function createComponent(type) {
        componentCounter++;
        const componentId = `component-${type}-${componentCounter}`;
        const component = document.createElement('div');

        component.id = componentId;
        component.className = `builder-component builder-${type}`;
        component.setAttribute('data-type', type);
        component.setAttribute('draggable', 'true');

        // Add component content based on type
        switch (type) {
            case 'row':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Row</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="row-content">
                        <div class="row">
                            <div class="col-md-12" data-column="true">
                                <div class="column-placeholder">Drop components here</div>
                            </div>
                        </div>
                    </div>
                `;
                break;

            case 'card':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Card</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Card Title</h4>
                        </div>
                        <div class="card-body" data-container="true">
                            <p>Card content goes here</p>
                        </div>
                    </div>
                `;
                break;

            case 'form':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Form</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <form>
                        <div class="form-content" data-container="true">
                            <div class="form-placeholder">Drop form fields here</div>
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-primary me-1">Submit</button>
                            <button type="button" class="btn btn-outline-secondary">Reset</button>
                        </div>
                    </form>
                `;
                break;

            case 'input':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Input Field</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label" for="field-${componentCounter}">Label</label>
                        <input type="text" class="form-control" id="field-${componentCounter}" name="field-${componentCounter}" placeholder="Enter value">
                    </div>
                `;
                break;

            case 'select':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Select Field</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label" for="select-${componentCounter}">Label</label>
                        <select class="form-select" id="select-${componentCounter}" name="select-${componentCounter}">
                            <option value="" disabled selected>Select an option</option>
                            <option value="option1">Option 1</option>
                            <option value="option2">Option 2</option>
                            <option value="option3">Option 3</option>
                        </select>
                    </div>
                `;
                break;

            case 'textarea':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Textarea</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="mb-1">
                        <label class="form-label" for="textarea-${componentCounter}">Label</label>
                        <textarea class="form-control" id="textarea-${componentCounter}" name="textarea-${componentCounter}" rows="3" placeholder="Enter text here"></textarea>
                    </div>
                `;
                break;

            case 'button':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Button</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary">Button</button>
                `;
                break;

            case 'table':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Table</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Header 1</th>
                                    <th>Header 2</th>
                                    <th>Header 3</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Data 1</td>
                                    <td>Data 2</td>
                                    <td>Data 3</td>
                                </tr>
                                <tr>
                                    <td>Data 4</td>
                                    <td>Data 5</td>
                                    <td>Data 6</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                `;
                break;

            case 'chart':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Chart</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Chart Title</h4>
                        </div>
                        <div class="card-body">
                            <div id="chart-${componentCounter}" style="height: 300px;">
                                <div class="d-flex justify-content-center align-items-center h-100">
                                    <p class="text-center">Chart placeholder - will be generated in the actual view</p>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                break;

            case 'alert':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Alert</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="alert alert-primary" role="alert">
                        This is a primary alert — check it out!
                    </div>
                `;
                break;

            case 'modal':
                component.innerHTML = `
                    <div class="component-header">
                        <span class="component-title">Modal</span>
                        <div class="component-actions">
                            <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-${componentCounter}">
                        Launch modal
                    </button>

                    <!-- Modal Preview (Not functional in builder) -->
                    <div class="modal fade" id="modal-${componentCounter}" tabindex="-1" aria-labelledby="modalLabel-${componentCounter}" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalLabel-${componentCounter}">Modal Title</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    Modal content goes here
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary">Save changes</button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                break;

                component.innerHTML = `
                <div class="component-header">
                    <span class="component-title">${type.charAt(0).toUpperCase() + type.slice(1)}</span>
                    <div class="component-actions">
                        <button class="btn-edit" data-id="${componentId}"><i class="fas fa-edit"></i></button>
                        <button class="btn-delete" data-id="${componentId}"><i class="fas fa-trash"></i></button>
                    </div>
                </div>
                <div class="component-content">
                    ${type.charAt(0).toUpperCase() + type.slice(1)} component
                </div>
            `;
        }

        // Add event listeners
        component.addEventListener('click', function (event) {
            // Don't select if clicking on a button
            if (!event.target.closest('button')) {
                selectComponent(component);
            }
        });

        // Add delete button functionality
        const deleteBtn = component.querySelector('.btn-delete');
        if (deleteBtn) {
            deleteBtn.addEventListener('click', function () {
                component.remove();

                // Reset properties panel if the selected component was deleted
                if (selectedComponent === component) {
                    resetPropertiesPanel();
                }

                // Check if canvas is empty and add placeholder if needed
                if (builderCanvas.children.length === 0) {
                    const placeholder = document.createElement('div');
                    placeholder.className = 'canvas-placeholder';
                    placeholder.textContent = 'Drag components here to build your UI';
                    builderCanvas.appendChild(placeholder);
                }
            });
        }

        // Add edit button functionality
        const editBtn = component.querySelector('.btn-edit');
        if (editBtn) {
            editBtn.addEventListener('click', function () {
                selectComponent(component);
            });
        }

        // Add drag and drop for containers (rows, cards, forms)
        const containers = component.querySelectorAll('[data-container="true"], [data-column="true"]');
        containers.forEach(container => {
            container.addEventListener('dragover', function (event) {
                event.preventDefault();
                event.stopPropagation();
            });

            container.addEventListener('drop', function (event) {
                event.preventDefault();
                event.stopPropagation();

                // Remove placeholder if present
                const placeholder = container.querySelector('.column-placeholder, .form-placeholder');
                if (placeholder) {
                    placeholder.remove();
                }

                const componentType = event.dataTransfer.getData('text/plain');
                const newComponent = createComponent(componentType);

                // Don't nest rows in rows
                if (componentType === 'row' && container.hasAttribute('data-column')) {
                    // Show error message or handle this case
                    alert('Rows cannot be nested within rows. Please use a different component.');
                    return;
                }

                container.appendChild(newComponent);

                // Select the newly created component
                selectComponent(newComponent);
            });
        });

        return component;
    }

    /**
     * Select a component and show its properties
     * @param {HTMLElement} component - The component to select
     */
    function selectComponent(component) {
        // Deselect previously selected component
        if (selectedComponent) {
            selectedComponent.classList.remove('selected');
        }

        // Select new component
        selectedComponent = component;
        component.classList.add('selected');

        // Show component properties
        showComponentProperties(component);
    }

    /**
     * Show the properties of a component in the properties panel
     * @param {HTMLElement} component - The component to show properties for
     */
    function showComponentProperties(component) {
        const componentType = component.getAttribute('data-type');

        // Generate properties form based on component type
        let propertiesHtml = `<h5>${componentType.charAt(0).toUpperCase() + componentType.slice(1)} Properties</h5>`;

        switch (componentType) {
            case 'row':
                propertiesHtml += `
                <div class="mb-1">
                    <label class="form-label" for="row-columns">Columns</label>
                    <select class="form-select" id="row-columns">
                        <option value="1">1 Column</option>
                        <option value="2">2 Columns</option>
                        <option value="3">3 Columns</option>
                        <option value="4">4 Columns</option>
                        <option value="6">6 Columns</option>
                    </select>
                </div>
                <div class="mb-1">
                    <label class="form-label" for="row-class">CSS Class</label>
                    <input type="text" class="form-control" id="row-class" value="">
                </div>
            `;
                break;

            case 'card':
                // Get current values
                const cardTitle = component.querySelector('.card-title')?.textContent || 'Card Title';
                const cardContent = component.querySelector('.card-body p')?.textContent || '';
                const hasFooter = component.querySelector('.card-footer') !== null;

                propertiesHtml += `
                <div class="mb-1">
                    <label class="form-label" for="card-title">Card Title</label>
                    <input type="text" class="form-control" id="card-title" value="${cardTitle}">
                </div>
                <div class="mb-1">
                    <label class="form-label" for="card-content">Card Content</label>
                    <textarea class="form-control" id="card-content" rows="3">${cardContent}</textarea>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" id="card-footer" ${hasFooter ? 'checked' : ''}>
                    <label class="form-check-label" for="card-footer">Show Footer</label>
                </div>
                <div class="mb-1">
                    <label class="form-label" for="card-class">CSS Class</label>
                    <input type="text" class="form-control" id="card-class" value="">
                </div>
            `;
                break;

            case 'form':
                // Get current values
                const formMethod = component.querySelector('form')?.getAttribute('method') || 'POST';
                const formAction = component.querySelector('form')?.getAttribute('action') || '';

                propertiesHtml += `
                <div class="mb-1">
                    <label class="form-label" for="form-method">Method</label>
                    <select class="form-select" id="form-method">
                        <option value="POST" ${formMethod === 'POST' ? 'selected' : ''}>POST</option>
                        <option value="GET" ${formMethod === 'GET' ? 'selected' : ''}>GET</option>
                        <option value="PUT" ${formMethod === 'PUT' ? 'selected' : ''}>PUT</option>
                        <option value="PATCH" ${formMethod === 'PATCH' ? 'selected' : ''}>PATCH</option>
                        <option value="DELETE" ${formMethod === 'DELETE' ? 'selected' : ''}>DELETE</option>
                    </select>
                </div>
                <div class="mb-1">
                    <label class="form-label" for="form-action">Action</label>
                    <input type="text" class="form-control" id="form-action" value="${formAction}">
                </div>
                <div class="mb-1">
                    <label class="form-label" for="form-class">CSS Class</label>
                    <input type="text" class="form-control" id="form-class" value="">
                </div>
            `;
                break;

            case 'input':
                // Get current values
                const inputLabel = component.querySelector('.form-label')?.textContent || 'Label';
                const inputEl = component.querySelector('input');
                const inputName = inputEl?.name || '';
                const inputType = inputEl?.type || 'text';
                const inputPlaceholder = inputEl?.placeholder || '';
                const inputRequired = inputEl?.hasAttribute('required') || false;

                propertiesHtml += `
                <div class="mb-1">
                    <label class="form-label" for="input-label">Label</label>
                    <input type="text" class="form-control" id="input-label" value="${inputLabel}">
                </div>
                <div class="mb-1">
                    <label class="form-label" for="input-name">Name</label>
                    <input type="text" class="form-control" id="input-name" value="${inputName}">
                </div>
                <div class="mb-1">
                    <label class="form-label" for="input-type">Type</label>
                    <select class="form-select" id="input-type">
                        <option value="text" ${inputType === 'text' ? 'selected' : ''}>Text</option>
                        <option value="email" ${inputType === 'email' ? 'selected' : ''}>Email</option>
                        <option value="password" ${inputType === 'password' ? 'selected' : ''}>Password</option>
                        <option value="number" ${inputType === 'number' ? 'selected' : ''}>Number</option>
                        <option value="date" ${inputType === 'date' ? 'selected' : ''}>Date</option>
                        <option value="tel" ${inputType === 'tel' ? 'selected' : ''}>Telephone</option>
                        <option value="url" ${inputType === 'url' ? 'selected' : ''}>URL</option>
                        <option value="file" ${inputType === 'file' ? 'selected' : ''}>File</option>
                        <option value="hidden" ${inputType === 'hidden' ? 'selected' : ''}>Hidden</option>
                    </select>
                </div>
                <div class="mb-1">
                    <label class="form-label" for="input-placeholder">Placeholder</label>
                    <input type="text" class="form-control" id="input-placeholder" value="${inputPlaceholder}">
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" id="input-required" ${inputRequired ? 'checked' : ''}>
                    <label class="form-check-label" for="input-required">Required</label>
                </div>
                <div class="mb-1">
                    <label class="form-label" for="input-class">CSS Class</label>
                    <input type="text" class="form-control" id="input-class" value="">
                </div>
            `;
                break;

            // Add other component types as needed...

            default:
                propertiesHtml += `
                <div class="mb-1">
                    <label class="form-label" for="component-class">CSS Class</label>
                    <input type="text" class="form-control" id="component-class" value="">
                </div>
            `;
        }

        // Add apply button
        propertiesHtml += `
        <div class="mt-2">
            <button type="button" id="apply-properties" class="btn btn-primary">Apply</button>
        </div>
    `;

        // Update properties panel
        propertiesPanel.innerHTML = propertiesHtml;

        // Add event listener to apply button
        const applyButton = document.getElementById('apply-properties');
        if (applyButton) {
            applyButton.addEventListener('click', function () {
                applyComponentProperties(component);
            });
        }

        // Add event listeners for property changes
        switch (componentType) {
            case 'row':
                const columnsSelect = document.getElementById('row-columns');
                if (columnsSelect) {
                    // Set initial value based on current columns
                    const currentColumns = component.querySelectorAll('[data-column="true"]').length;
                    columnsSelect.value = currentColumns.toString();

                    columnsSelect.addEventListener('change', function () {
                        const columnCount = parseInt(this.value);
                        updateRowColumns(component, columnCount);
                    });
                }
                break;

            case 'card':
                const cardTitleInput = document.getElementById('card-title');
                const cardContentInput = document.getElementById('card-content');
                const cardFooterCheckbox = document.getElementById('card-footer');

                if (cardTitleInput) {
                    cardTitleInput.addEventListener('input', function () {
                        const titleElement = component.querySelector('.card-title');
                        if (titleElement) {
                            titleElement.textContent = this.value;
                        }
                    });
                }

                if (cardContentInput) {
                    cardContentInput.addEventListener('input', function () {
                        const contentElement = component.querySelector('.card-body p');
                        if (contentElement) {
                            contentElement.textContent = this.value;
                        }
                    });
                }

                if (cardFooterCheckbox) {
                    cardFooterCheckbox.addEventListener('change', function () {
                        toggleCardFooter(component, this.checked);
                    });
                }
                break;

            case 'input':
                const inputLabelInput = document.getElementById('input-label');
                const inputNameInput = document.getElementById('input-name');
                const inputTypeSelect = document.getElementById('input-type');
                const inputPlaceholderInput = document.getElementById('input-placeholder');
                const inputRequiredCheckbox = document.getElementById('input-required');

                if (inputLabelInput) {
                    inputLabelInput.addEventListener('input', function () {
                        const labelElement = component.querySelector('.form-label');
                        if (labelElement) {
                            labelElement.textContent = this.value;
                        }
                    });
                }

                if (inputNameInput) {
                    inputNameInput.addEventListener('input', function () {
                        const inputElement = component.querySelector('input');
                        if (inputElement) {
                            inputElement.name = this.value;
                            inputElement.id = this.value;
                        }
                    });
                }

                if (inputTypeSelect) {
                    inputTypeSelect.addEventListener('change', function () {
                        const inputElement = component.querySelector('input');
                        if (inputElement) {
                            inputElement.type = this.value;
                        }
                    });
                }

                if (inputPlaceholderInput) {
                    inputPlaceholderInput.addEventListener('input', function () {
                        const inputElement = component.querySelector('input');
                        if (inputElement) {
                            inputElement.placeholder = this.value;
                        }
                    });
                }

                if (inputRequiredCheckbox) {
                    inputRequiredCheckbox.addEventListener('change', function () {
                        const inputElement = component.querySelector('input');
                        if (inputElement) {
                            if (this.checked) {
                                inputElement.setAttribute('required', '');
                            } else {
                                inputElement.removeAttribute('required');
                            }
                        }
                    });
                }
                break;

            // Add event listeners for other component types...
        }
    }

    /**
     * Apply component properties
     * @param {HTMLElement} component - The component to apply properties to
     */
    function applyComponentProperties(component) {
        const componentType = component.getAttribute('data-type');

        switch (componentType) {
            case 'row':
                const columnsSelect = document.getElementById('row-columns');
                const rowClass = document.getElementById('row-class');

                if (columnsSelect) {
                    const columnCount = parseInt(columnsSelect.value);
                    updateRowColumns(component, columnCount);
                }

                if (rowClass) {
                    const rowElement = component.querySelector('.row');
                    if (rowElement) {
                        // Remove old custom classes and apply new ones
                        rowElement.className = 'row ' + rowClass.value;
                    }
                }
                break;

            case 'card':
                const cardTitle = document.getElementById('card-title');
                const cardContent = document.getElementById('card-content');
                const cardFooter = document.getElementById('card-footer');
                const cardClass = document.getElementById('card-class');

                if (cardTitle) {
                    const titleElement = component.querySelector('.card-title');
                    if (titleElement) {
                        titleElement.textContent = cardTitle.value;
                    }
                }

                if (cardContent) {
                    const contentElement = component.querySelector('.card-body p');
                    if (contentElement) {
                        contentElement.textContent = cardContent.value;
                    }
                }

                if (cardFooter) {
                    toggleCardFooter(component, cardFooter.checked);
                }

                if (cardClass) {
                    const cardElement = component.querySelector('.card');
                    if (cardElement) {
                        // Remove old custom classes and apply new ones
                        cardElement.className = 'card ' + cardClass.value;
                    }
                }
                break;

            case 'form':
                const formMethod = document.getElementById('form-method');
                const formAction = document.getElementById('form-action');
                const formClass = document.getElementById('form-class');

                if (formMethod && formAction) {
                    const formElement = component.querySelector('form');
                    if (formElement) {
                        formElement.method = formMethod.value;
                        formElement.action = formAction.value;

                        if (formClass && formClass.value) {
                            formElement.className = formClass.value;
                        }
                    }
                }
                break;

            case 'input':
                const inputLabel = document.getElementById('input-label');
                const inputName = document.getElementById('input-name');
                const inputType = document.getElementById('input-type');
                const inputPlaceholder = document.getElementById('input-placeholder');
                const inputRequired = document.getElementById('input-required');
                const inputClass = document.getElementById('input-class');

                if (inputLabel && inputName && inputType && inputPlaceholder) {
                    const labelElement = component.querySelector('.form-label');
                    const inputElement = component.querySelector('input');

                    if (labelElement && inputElement) {
                        labelElement.textContent = inputLabel.value;
                        labelElement.setAttribute('for', inputName.value);

                        inputElement.name = inputName.value;
                        inputElement.id = inputName.value;
                        inputElement.type = inputType.value;
                        inputElement.placeholder = inputPlaceholder.value;

                        if (inputRequired && inputRequired.checked) {
                            inputElement.setAttribute('required', '');
                        } else {
                            inputElement.removeAttribute('required');
                        }

                        if (inputClass && inputClass.value) {
                            inputElement.className = 'form-control ' + inputClass.value;
                        }
                    }
                }
                break;

            // Add property applications for other component types...
        }
    }

    /**
     * Update the number of columns in a row component
     * @param {HTMLElement} component - The row component
     * @param {number} columnCount - The number of columns to create
     */
    function updateRowColumns(component, columnCount) {
        const rowContent = component.querySelector('.row-content .row');
        if (!rowContent) return;

        // Calculate column width
        const colWidth = Math.floor(12 / columnCount);

        // Get existing columns
        const existingColumns = Array.from(rowContent.querySelectorAll('[data-column="true"]'));
        const existingCount = existingColumns.length;

        if (columnCount > existingCount) {
            // Add new columns
            for (let i = existingCount; i < columnCount; i++) {
                const column = document.createElement('div');
                column.className = `col-md-${colWidth}`;
                column.setAttribute('data-column', 'true');
                column.innerHTML = '<div class="column-placeholder">Drop components here</div>';

                // Add drag and drop for column
                setupColumnDragAndDrop(column);

                rowContent.appendChild(column);
            }
        } else if (columnCount < existingCount) {
            // Remove extra columns
            // First, move any components from removed columns to the first column
            const firstColumn = existingColumns[0];
            for (let i = columnCount; i < existingCount; i++) {
                const componentsToMove = Array.from(existingColumns[i].children);
                componentsToMove.forEach(child => {
                    if (!child.classList.contains('column-placeholder')) {
                        firstColumn.appendChild(child);
                    }
                });
            }

            // Then remove the extra columns
            for (let i = existingCount - 1; i >= columnCount; i--) {
                existingColumns[i].remove();
            }
        }

        // Update column widths
        const columns = rowContent.querySelectorAll('[data-column="true"]');
        columns.forEach(column => {
            column.className = `col-md-${colWidth}`;
        });
    }

    /**
     * Setup drag and drop for a column
     * @param {HTMLElement} column - The column element
     */
    function setupColumnDragAndDrop(column) {
        column.addEventListener('dragover', function (event) {
            event.preventDefault();
            event.stopPropagation();
        });

        column.addEventListener('drop', function (event) {
            event.preventDefault();
            event.stopPropagation();

            // Remove placeholder if present
            const placeholder = column.querySelector('.column-placeholder');
            if (placeholder) {
                placeholder.remove();
            }

            const componentType = event.dataTransfer.getData('text/plain');

            // Don't allow rows in columns of rows
            if (componentType === 'row') {
                alert('Rows cannot be nested within rows. Please use a different component.');
                return;
            }

            const newComponent = createComponent(componentType);
            column.appendChild(newComponent);

            // Select the newly created component
            selectComponent(newComponent);
        });
    }

    /**
     * Toggle the footer of a card component
     * @param {HTMLElement} component - The card component
     * @param {boolean} show - Whether to show the footer
     */
    function toggleCardFooter(component, show) {
        const card = component.querySelector('.card');
        if (!card) return;

        // Remove existing footer if any
        const existingFooter = card.querySelector('.card-footer');
        if (existingFooter) {
            existingFooter.remove();
        }

        // Add new footer if requested
        if (show) {
            const footer = document.createElement('div');
            footer.className = 'card-footer';
            footer.innerHTML = '<p>Card footer</p>';
            card.appendChild(footer);
        }
    }

    /**
     * Reset the properties panel
     */
    function resetPropertiesPanel() {
        selectedComponent = null;
        propertiesPanel.innerHTML = '<div class="properties-placeholder">Select a component to edit its properties</div>';
    }

    /**
     * Initialize the generate button
     */
    function initGenerateButton() {
        generateBtn.addEventListener('click', function () {
            const viewName = document.getElementById('view-name').value;
            if (!viewName) {
                alert('Please enter a view name');
                return;
            }

            const viewPath = document.getElementById('view-path').value || 'resources/views';
            const generateController = document.getElementById('generate-controller').checked;

            // Get layout structure
            const layout = {
                title: viewName.charAt(0).toUpperCase() + viewName.slice(1),
                components: [],
                generate_controller: generateController
            };

            // Process all components in the canvas
            const components = builderCanvas.querySelectorAll(':scope > .builder-component');
            components.forEach(component => {
                const componentData = serializeComponent(component);
                if (componentData) {
                    layout.components.push(componentData);
                }
            });

            // Check if there are any components
            if (layout.components.length === 0) {
                alert('Please add at least one component to the canvas');
                return;
            }

            // Send layout to server
            generateFiles(viewName, viewPath, layout);
        });
    }

    /**
     * Initialize the clear canvas button
     */
    function initClearCanvasButton() {
        clearCanvasBtn.addEventListener('click', function () {
            if (confirm('Are you sure you want to clear the canvas? This will remove all components.')) {
                // Remove all components
                while (builderCanvas.firstChild) {
                    builderCanvas.removeChild(builderCanvas.firstChild);
                }

                // Add placeholder
                const placeholder = document.createElement('div');
                placeholder.className = 'canvas-placeholder';
                placeholder.textContent = 'Drag components here to build your UI';
                builderCanvas.appendChild(placeholder);

                // Reset properties panel
                resetPropertiesPanel();
            }
        });
    }

    /**
     * Serialize a component to JSON
     * @param {HTMLElement} component - The component to serialize
     * @returns {Object|null} - The serialized component data or null if invalid
     */
    function serializeComponent(component) {
        const type = component.getAttribute('data-type');
        if (!type) return null;

        const result = {
            type: type,
            id: component.id
        };

        switch (type) {
            case 'row':
                result.columns = [];
                const columns = component.querySelectorAll('[data-column="true"]');
                columns.forEach(column => {
                    const colData = {
                        class: column.className,
                        components: []
                    };

                    // Get components in this column
                    const colComponents = column.querySelectorAll('.builder-component');
                    colComponents.forEach(colComponent => {
                        const colComponentData = serializeComponent(colComponent);
                        if (colComponentData) {
                            colData.components.push(colComponentData);
                        }
                    });

                    result.columns.push(colData);
                });
                break;

            case 'card':
                const cardElement = component.querySelector('.card');
                if (cardElement) {
                    result.class = cardElement.className.replace('card', '').trim();

                    const titleElement = cardElement.querySelector('.card-title');
                    if (titleElement) {
                        result.header = titleElement.textContent;
                    }

                    const contentElement = cardElement.querySelector('.card-body p');
                    if (contentElement) {
                        result.content = contentElement.textContent;
                    }

                    const footerElement = cardElement.querySelector('.card-footer');
                    if (footerElement) {
                        result.footer = footerElement.innerHTML;
                    }

                    // Get components in card body
                    result.components = [];
                    const cardComponents = cardElement.querySelectorAll('.card-body .builder-component');
                    cardComponents.forEach(cardComponent => {
                        const cardComponentData = serializeComponent(cardComponent);
                        if (cardComponentData) {
                            result.components.push(cardComponentData);
                        }
                    });
                }
                break;

            case 'form':
                const formElement = component.querySelector('form');
                if (formElement) {
                    result.method = formElement.getAttribute('method') || 'POST';
                    result.action = formElement.getAttribute('action') || '';
                    result.class = formElement.className;

                    // Get form fields
                    result.fields = [];
                    const formFields = formElement.querySelectorAll('.form-content .builder-component');
                    formFields.forEach(field => {
                        const fieldData = serializeComponent(field);
                        if (fieldData && (fieldData.type === 'input' || fieldData.type === 'select' || fieldData.type === 'textarea')) {
                            result.fields.push(fieldData);
                        }
                    });
                }
                break;

            case 'input':
                const inputElement = component.querySelector('input');
                const labelElement = component.querySelector('.form-label');

                if (inputElement && labelElement) {
                    result.label = labelElement.textContent;
                    result.name = inputElement.name || inputElement.id;
                    result.type = inputElement.type || 'text';
                    result.placeholder = inputElement.placeholder || '';
                    result.required = inputElement.hasAttribute('required');
                    result.class = inputElement.className.replace('form-control', '').trim();
                }
                break;

            case 'select':
                const selectElement = component.querySelector('select');
                const selectLabelElement = component.querySelector('.form-label');

                if (selectElement && selectLabelElement) {
                    result.label = selectLabelElement.textContent;
                    result.name = selectElement.name || selectElement.id;
                    result.required = selectElement.hasAttribute('required');
                    result.class = selectElement.className.replace('form-select', '').trim();

                    // Get options
                    result.options = [];
                    const options = selectElement.querySelectorAll('option');
                    options.forEach(option => {
                        result.options.push({
                            value: option.value,
                            text: option.textContent,
                            selected: option.hasAttribute('selected')
                        });
                    });
                }
                break;

            case 'textarea':
                const textareaElement = component.querySelector('textarea');
                const textareaLabelElement = component.querySelector('.form-label');

                if (textareaElement && textareaLabelElement) {
                    result.label = textareaLabelElement.textContent;
                    result.name = textareaElement.name || textareaElement.id;
                    result.rows = textareaElement.rows || 3;
                    result.placeholder = textareaElement.placeholder || '';
                    result.required = textareaElement.hasAttribute('required');
                    result.class = textareaElement.className.replace('form-control', '').trim();
                }
                break;

            case 'button':
                const buttonElement = component.querySelector('button');

                if (buttonElement) {
                    result.text = buttonElement.textContent;
                    result.type = buttonElement.type || 'button';
                    result.class = buttonElement.className;
                }
                break;

            case 'table':
                const tableElement = component.querySelector('table');

                if (tableElement) {
                    result.class = tableElement.className;
                    result.responsive = component.querySelector('.table-responsive') !== null;

                    // Get headers
                    result.headers = [];
                    const headers = tableElement.querySelectorAll('thead th');
                    headers.forEach(header => {
                        result.headers.push(header.textContent);
                    });
                }
                break;

            case 'alert':
                const alertElement = component.querySelector('.alert');

                if (alertElement) {
                    result.type = '';

                    // Determine alert type from classes
                    const alertClasses = ['primary', 'secondary', 'success', 'danger', 'warning', 'info', 'light', 'dark'];
                    alertClasses.forEach(className => {
                        if (alertElement.classList.contains(`alert-${className}`)) {
                            result.type = className;
                        }
                    });

                    result.message = alertElement.textContent.trim();
                    result.dismissible = alertElement.classList.contains('alert-dismissible');
                    result.class = alertElement.className
                        .replace('alert', '')
                        .replace(`alert-${result.type}`, '')
                        .replace('alert-dismissible', '')
                        .replace('fade', '')
                        .replace('show', '')
                        .trim();
                }
                break;

            case 'modal':
                const modalTrigger = component.querySelector('button');
                const modalElement = component.querySelector('.modal');

                if (modalTrigger && modalElement) {
                    result.triggerText = modalTrigger.textContent.trim();
                    result.triggerClass = modalTrigger.className.replace('btn', '').replace('btn-primary', '').trim();

                    const titleElement = modalElement.querySelector('.modal-title');
                    if (titleElement) {
                        result.title = titleElement.textContent;
                    }

                    const bodyElement = modalElement.querySelector('.modal-body');
                    if (bodyElement) {
                        result.content = bodyElement.textContent.trim();
                    }

                    const footerElement = modalElement.querySelector('.modal-footer');
                    result.footer = footerElement !== null;

                    // Determine modal size
                    const dialogElement = modalElement.querySelector('.modal-dialog');
                    if (dialogElement) {
                        if (dialogElement.classList.contains('modal-lg')) {
                            result.size = 'large';
                        } else if (dialogElement.classList.contains('modal-sm')) {
                            result.size = 'small';
                        } else if (dialogElement.classList.contains('modal-xl')) {
                            result.size = 'extra-large';
                        } else {
                            result.size = 'medium';
                        }
                    }
                }
                break;

            // Add serialization for other component types...

            default:
                // Default handler for simple components
                const contentElement = component.querySelector('.component-content');
                if (contentElement) {
                    result.content = contentElement.textContent.trim();
                }
        }

        return result;
    }

    /**
     * Generate files based on the layout
     * @param {string} name - The name of the view
     * @param {string} path - The path to save the view
     * @param {Object} layout - The layout configuration
     */
    function generateFiles(name, path, layout) {
        // Show loading state
        generateBtn.disabled = true;
        generateBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Generating...';

        // Send request to server
        fetch('/swattech-ui/generate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                name: name,
                path: path,
                layout: layout
            })
        })
            .then(response => response.json())
            .then(data => {
                // Reset button state
                generateBtn.disabled = false;
                generateBtn.innerHTML = '<i class="fas fa-code me-1"></i> Generate';

                if (data.success) {
                    // Show success modal
                    const resultModal = new bootstrap.Modal(document.getElementById('result-modal'));
                    const resultMessage = document.getElementById('result-message');
                    const fileList = document.getElementById('file-list');

                    // Set message
                    resultMessage.textContent = data.message || 'Files have been generated successfully!';
                    resultMessage.className = 'alert alert-success mb-3';

                    // Clear and populate file list
                    fileList.innerHTML = '';
                    data.files.forEach(file => {
                        const listItem = document.createElement('li');
                        listItem.className = 'list-group-item';
                        listItem.innerHTML = `<i class="fas fa-file-code me-2"></i> ${file}`;
                        fileList.appendChild(listItem);
                    });

                    // Show the modal
                    resultModal.show();
                } else {
                    // Show error message
                    const resultModal = new bootstrap.Modal(document.getElementById('result-modal'));
                    const resultMessage = document.getElementById('result-message');
                    resultMessage.textContent = data.message || 'Error generating files';
                    resultMessage.className = 'alert alert-danger mb-3';

                    // Clear file list
                    document.getElementById('file-list').innerHTML = '';

                    // Show the modal
                    resultModal.show();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                generateBtn.disabled = false;
                generateBtn.innerHTML = '<i class="fas fa-code me-1"></i> Generate';

                // Show error message
                alert('Error generating files. Please try again.');
            });
    }
});
