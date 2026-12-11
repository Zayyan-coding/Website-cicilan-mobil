import { reactive } from "vue";

export const auth = reactive({
    token: localStorage.getItem('token'),
    name: localStorage.getItem('name'),
})

export const flash = reactive({ type: 'succes', text: ''})

export function setFlash(text, type = 'succes') {
    flash.text = text
    flash.type = type
}

export function saveLogin(data) {
    localStorage.setItem('token', data.token)
    localStorage.setItem('name', data.name)
    auth.token = data.token
    auth.name = data.name
}

export function clearLogin() {
    localStorage.removeItem('token')
    localStorage.removeItem('name')
    auth.token = null
    auth.name = null
}