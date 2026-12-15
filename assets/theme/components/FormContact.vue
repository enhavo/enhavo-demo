<template>
    <div v-if="submitted" class="contact-form__success" role="status">
        <p class="contact-form__success-title">{{ attr('data-success-title') }}</p>
        <p class="theme-text">{{ successMessage }}</p>
    </div>

    <form-form v-else :form="form" @submit="onSubmit" novalidate class="contact-form">
        <div class="contact-form__grid">
            <div class="contact-form__field" :class="{ 'has-error': hasError('name'), 'is-required': isRequired('name') }">
                <form-row :form="form.get('name')"></form-row>
            </div>
            <div class="contact-form__field" :class="{ 'has-error': hasError('email'), 'is-required': isRequired('email') }">
                <form-row :form="form.get('email')"></form-row>
            </div>
            <div class="contact-form__field contact-form__field--company" :class="{ 'has-error': hasError('company'), 'is-required': isRequired('company') }">
                <form-row :form="form.get('company')"></form-row>
            </div>
            <div class="contact-form__field contact-form__field--wide" :class="{ 'has-error': hasError('projectType') }">
                <span :id="selectId" class="contact-form__label">{{ typeField.label }}</span>
                <div ref="selectRef" class="contact-select" :class="{ 'is-open': selectOpen, 'is-selected': !!typeField.value }" @keydown.esc="closeSelect">
                    <button type="button" class="contact-select__trigger" aria-haspopup="listbox" :aria-expanded="selectOpen ? 'true' : 'false'" :aria-labelledby="selectId" @click="selectOpen = !selectOpen">
                        <span class="contact-select__value">{{ typeLabel }}</span>
                        <svg class="contact-select__caret" aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
                    </button>
                    <ul class="contact-select__list" role="listbox" :aria-labelledby="selectId" v-show="selectOpen">
                        <li v-for="choice in typeField.choices" :key="choice.value" role="option" :aria-selected="choice.value === typeField.value ? 'true' : 'false'">
                            <button type="button" class="contact-select__item" :class="{ 'is-selected': choice.value === typeField.value }" @click="selectType(choice)">
                                {{ choice.label }}<span aria-hidden="true">{{ choice.value === typeField.value ? '✓' : '' }}</span>
                            </button>
                        </li>
                    </ul>
                    <input type="hidden" :name="typeField.fullName" :value="typeField.value">
                </div>
                <form-errors :form="typeField"></form-errors>
            </div>
            <div class="contact-form__field contact-form__field--wide contact-form__field--message" :class="{ 'has-error': hasError('message'), 'is-required': isRequired('message') }">
                <form-row :form="form.get('message')"></form-row>
            </div>
        </div>
        <label class="contact-form__consent is-required" :class="{ 'has-error': hasError('disclaimer') }">
            <form-widget :form="form.get('disclaimer')"></form-widget>
            <span v-html="form.get('disclaimer')?.label"></span>
        </label>
        <div class="contact-form__actions">
            <form-errors :form="form.get('disclaimer')"></form-errors>
            <form-widget v-if="form.has('_token')" :form="form.get('_token')"></form-widget>
            <button class="theme-button theme-button--primary contact-form__submit" type="submit" :disabled="loading">
                {{ attr('data-submit-label') }} →
            </button>
        </div>
    </form-form>
</template>

<script setup lang="ts">
import {ref, computed, onMounted, onUnmounted} from "vue";
import {ChoiceForm} from "@enhavo/vue-form/model/ChoiceForm";
import {FormUtil} from "@enhavo/vue-form/form/FormUtil";

const props = defineProps<{
    form: ChoiceForm
}>()

const loading = ref(false)
const submitted = ref(false)
const successMessage = ref('')

const selectId = 'contact-project-type'
const typeField = props.form.get('projectType') as ChoiceForm
const selectOpen = ref(false)
const selectRef = ref<HTMLElement | null>(null)

const typeLabel = computed(() => {
    const choice = typeField.choices?.find((c: any) => c.value === typeField.value)
    return choice ? choice.label : (typeField.placeholder || '')
})

function attr(name: string): string
{
    const attributes = (props.form.attr || {}) as Record<string, string>
    return attributes[name] || ''
}

function selectType(choice: any): void
{
    typeField.value = choice.value
    typeField.dispatchChange?.()
    selectOpen.value = false
}

function closeSelect(): void
{
    selectOpen.value = false
}

function onDocumentClick(event: MouseEvent): void
{
    if (selectRef.value && !selectRef.value.contains(event.target as Node)) {
        selectOpen.value = false
    }
}

onMounted(() => document.addEventListener('click', onDocumentClick))
onUnmounted(() => document.removeEventListener('click', onDocumentClick))

function isRequired(name: string): boolean
{
    return !!props.form.get(name)?.required
}

function hasError(name: string): boolean
{
    const field = props.form.get(name)
    return !!field && Array.isArray(field.errors) && field.errors.length > 0
}

function applyErrors(formData: any): void
{
    props.form.errors = formData?.errors ?? []

    for (const child of (formData?.children ?? [])) {
        if (!props.form.has(child.name)) {
            continue
        }

        props.form.get(child.name).errors = child.errors ?? []

        if (child.name === '_token' && typeof child.value === 'string') {
            props.form.get('_token').value = child.value
        }
    }
}

async function onSubmit(event: Event): Promise<void>
{
    event.preventDefault()
    loading.value = true

    try {
        const response = await FormUtil.submitAsync(props.form)

        if (response?.data?.success) {
            if (response.data.redirect) {
                window.location.href = response.data.redirect
                return
            }
            successMessage.value = response.data.message || attr('data-success-text')
            submitted.value = true
        }
    } catch (error: any) {
        const data = error?.response?.data

        if (data?.form) {
            applyErrors(data.form)
        }
    } finally {
        loading.value = false
    }
}
</script>
