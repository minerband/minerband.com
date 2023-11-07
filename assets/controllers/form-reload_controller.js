import { Controller } from '@hotwired/stimulus';
export default class extends Controller {
    connect() {
        console.log('form-reload_controller connected')
    }

    update() {
        console.log('form-reload_controller update')
        window.location.reload();
    }
}
