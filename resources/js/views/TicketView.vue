<template>
    <div class="container mx-auto p-4 bg-white min-h-screen">

      <div class="card shadow-lg rounded-lg">
        <div class="p-4 flex justify-between items-center border-b">
          <span class="text-2xl font-bold text-gray-700">Tickets Management</span>
          <div class="flex gap-2">
            <Button v-if="!authToken" label="Authorize" @click="authDialog = true" class="p-button-warning" />
            <template v-else>
              <Button label="Authorized" class="p-button-warning" disabled />
              <Button label="Logout" @click="handleLogout" class="p-button-secondary" />
            </template>
          </div>
        </div>

        <div class="p-4 flex flex-col space-y-4">
          <Message v-if="error" severity="error" :closable="true" @close="error = null">{{ error }}</Message>

          <template v-if="!loading">
            <div class="flex justify-between items-center gap-4">
              <div class="flex-1">
                <span class="p-input-icon-left w-full">
                  <i class="pi pi-search" />
                  <InputText v-model="searchQuery" placeholder="Search tickets..."
                    class="w-full p-2 pl-8 border rounded" />
                </span>
              </div>
              <Button label="Add Ticket" icon="pi pi-plus" @click="openNew" :disabled="!authToken"
                class="p-button-success custom-button whitespace-nowrap" />
            </div>

            <DataTable :value="filteredTickets" :paginator="true" :rows="perPage" :lazy="true"
              :totalRecords="total" :first="(currentPage - 1) * perPage" :sortField="sortField" :sortOrder="sortOrder"
              @page="onPage" @sort="onSort" tableStyle="min-width: 50rem">
              <Column field="title" header="Title" sortable class="font-medium"></Column>
              <Column field="description" header="Description"></Column>
              <Column field="status" header="Status" sortable>
                <template #body="{ data }">
                  <Tag :value="data.status" :severity="getStatusSeverity(data.status)" />
                </template>
              </Column>
              <Column header="Actions" headerClass="text-center" bodyClass="text-center">
                <template #body="slotProps">
                  <span @click="editTicket(slotProps.data)" class="mr-3 cursor-pointer" role="button"
                    aria-label="Edit ticket" tabindex="0">
                    <FontAwesomeIcon :icon="faPencil" />
                  </span>
                  <span @click="confirmDeleteTicket(slotProps.data)" class="cursor-pointer" role="button"
                    aria-label="Delete ticket" tabindex="0">
                    <FontAwesomeIcon :icon="faTrash" />
                  </span>
                </template>
              </Column>
              <template #empty>
                <div class="flex flex-col items-center justify-center py-12 px-4">
                  <div class="w-16 h-16 mb-4">
                    <svg viewBox="0 0 24 24" fill="none" class="w-full h-full text-gray-300" stroke="currentColor"
                      stroke-width="2">
                      <path
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                        stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                  </div>
                  <template v-if="!authToken">
                    <h3 class="text-lg font-medium text-gray-900 mb-1">Authentication Required</h3>
                    <p class="text-sm text-gray-500 text-center max-w-sm">
                      Please authorize to view tickets.
                    </p>
                  </template>
                  <template v-else>
                    <h3 class="text-lg font-medium text-gray-900 mb-1">No Tickets Found</h3>
                    <p class="text-sm text-gray-500 text-center max-w-sm">
                      Start by creating your first ticket using the "Add Ticket" button above.
                    </p>
                  </template>
                </div>
              </template>
            </DataTable>
          </template>
          <template v-else>
            <div class="flex justify-between items-center gap-4">
              <div class="flex-1 h-10 bg-gray-100 rounded-lg animate-pulse"></div>
              <div class="h-10 w-24 bg-gray-100 rounded-lg animate-pulse"></div>
            </div>

            <div class="space-y-4">
              <div v-for="i in 5" :key="i" class="grid grid-cols-12 gap-4 items-center">
                <div class="col-span-4 h-4 bg-gray-100 rounded-lg animate-pulse"></div>
                <div class="col-span-5 h-4 bg-gray-100 rounded-lg animate-pulse"></div>
                <div class="col-span-2 h-4 bg-gray-100 rounded-lg animate-pulse"></div>
                <div class="col-span-1 h-4 bg-gray-100 rounded-lg animate-pulse"></div>
              </div>

              <div class="grid justify-items-center mt-4">
                <div class="h-8 w-48 bg-gray-100 rounded-lg animate-pulse mt-4 mb-4"></div>
              </div>
            </div>
          </template>
        </div>
      </div>

      <Dialog v-model:visible="ticketDialog" :style="{ width: DIALOG_WIDTH_FORM }"
        :header="isEditMode ? 'Edit Ticket' : 'Create Ticket'" :modal="true" class="p-fluid rounded-lg"
        @hide="hideDialog" position="center" :draggable="false">

        <div class="field mt-4">
          <label for="title" class="block text-gray-700 font-medium mb-2">Title</label>
          <InputText id="title" v-model.trim="currentTicket.title" required autofocus class="w-full p-2 border rounded"
            :class="{ 'border-red-500': submitted && !currentTicket.title }" />
          <small v-if="submitted && !currentTicket.title" class="text-red-500">Title is required.</small>
          <small v-if="validationErrors.title" class="text-red-500">{{ validationErrors.title[0] }}</small>
        </div>

        <div class="field mt-4">
          <label for="description" class="block text-gray-700 font-medium mb-2">Description</label>
          <Textarea id="description" v-model="currentTicket.description" required rows="3"
            class="w-full p-2 border rounded" />
          <small v-if="submitted && !currentTicket.description" class="text-red-500">Description is required.</small>
          <small v-if="validationErrors.description" class="text-red-500">{{ validationErrors.description[0] }}</small>
        </div>

        <div class="field mt-4">
          <label for="status" class="block text-gray-700 font-medium mb-2">Status</label>
          <Dropdown id="status" v-model="currentTicket.status" :options="statuses" placeholder="Select a Status"
            class="w-full" />
          <small v-if="submitted && !currentTicket.status" class="text-red-500">Status is required.</small>
        </div>

        <template #footer>
          <Button label="Cancel" :disabled="submitted" @click="hideDialog"
            class="p-button-text text-gray-600 hover:bg-gray-100" />
          <Button :label="isEditMode ? 'Update' : 'Create'" @click="saveTicket" :disabled="submitted"
            class="custom-button" />
        </template>
      </Dialog>

      <Dialog v-model:visible="authDialog" :style="{ width: DIALOG_WIDTH_AUTH }" header="Authorization" :modal="true"
        @hide="hideAuthDialog" position="center" :draggable="false">
        <div class="field mt-4">
          <label for="username" class="block text-gray-700 font-medium mb-2">Name</label>
          <InputText id="username" v-model.trim="username" required="true" class="w-full p-2 border rounded" />
          <small class="text-red-500 text-sm" v-if="submitted && !username">Name is required.</small>
        </div>
        <div class="field mt-4">
          <label for="secret" class="block text-gray-700 font-medium mb-2">Secret</label>
          <InputText id="secret" v-model.trim="secret" type="password" required="true" class="w-full p-2 border rounded" />
          <small class="text-red-500 text-sm" v-if="submitted && !secret">Secret is required.</small>
          <small v-if="validationErrors.name" class="text-red-500">{{ validationErrors.name[0] }}</small>
          <small v-if="validationErrors.secret" class="text-red-500">{{ validationErrors.secret[0] }}</small>
          <small v-if="validationErrors.error" class="text-red-500">{{ validationErrors.error }}</small>
        </div>
        <template #footer>
          <Button label="Cancel" :disabled="submitted" @click="authDialog = false"
            class="p-button-text text-gray-600 hover:bg-gray-100" />
          <Button label="Authorize" @click="login" :disabled="submitted" class="p-button-success" />
        </template>
      </Dialog>

      <Dialog v-model:visible="deleteTicketDialog" :style="{ width: DIALOG_WIDTH_FORM }" header="Confirm Deletion" :modal="true" position="center" :draggable="false">
        <div class="confirmation-content flex items-center">
          <i class="pi pi-exclamation-triangle mr-3 text-yellow-500" style="font-size: 2rem" />
          <span v-if="currentTicket.title" class="text-gray-700">Are you sure you want to delete <b>{{ currentTicket.title
              }}</b>?</span>
        </div>
        <template #footer>
          <Button label="No" :disabled="submitted" @click="deleteTicketDialog = false"
            class="p-button-text text-gray-600 hover:bg-gray-100" />
          <Button label="Yes" @click="deleteTicket" :disabled="submitted"
            class="bg-red-500 hover:bg-red-600 border-red-500" />
        </template>
      </Dialog>
    </div>
  </template>

  <script setup lang="ts">
  import { ref, onMounted, computed, watch } from 'vue'
  import { useRoute } from 'vue-router'
  import DataTable from 'primevue/datatable'
  import Column from 'primevue/column'
  import Button from 'primevue/button'
  import Dialog from 'primevue/dialog'
  import InputText from 'primevue/inputtext'
  import Textarea from 'primevue/textarea'
  import Dropdown from 'primevue/dropdown'
  import Tag from 'primevue/tag'
  import Message from 'primevue/message'
  import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
  import { faPencil, faTrash } from '@fortawesome/free-solid-svg-icons'
  import type { DataTablePageEvent, DataTableSortEvent } from 'primevue'
  import { toast } from 'vue3-toastify'
  import 'vue3-toastify/dist/index.css'

  import { useTicketStore } from '@/stores/ticketStore'
  import { authService } from '@/services/authService'
  import { storeToRefs } from 'pinia'
  import { AxiosError } from 'axios'

  const DIALOG_WIDTH_FORM = '450px'
  const DIALOG_WIDTH_AUTH = '350px'

  const ticketStore = useTicketStore()
  const { tickets, loading, statuses, currentTicket, authToken, error, currentPage, perPage, total } = storeToRefs(ticketStore)
  const route = useRoute()

  interface Ticket {
    id?: number | string;
    title: string;
    description: string;
    status: string;
  }

  interface ValidationErrors {
    title?: string[];
    description?: string[];
    name?: string[];
    secret?: string[];
    error?: string;
  }

  const ticketDialog = ref(false);
  const deleteTicketDialog = ref(false);
  const submitted = ref(false);
  const searchQuery = ref('');
  const sortField = ref('');
  const sortOrder = ref(0);
  const authDialog = ref(false)
  const username = ref('')
  const secret = ref('')
  const validationErrors = ref<ValidationErrors>({});
  const isEditMode = ref(false);

  onMounted(async () => {
    if (route.query.auth === 'required') {
      authDialog.value = true
      return
    }

    if (authService.getToken()) {
      try {
        await loadTickets()
      } catch {
        toast.error(error.value || 'Error loading tickets.')
      }
      return
    }

    const sessionValid = await authService.checkSession()
    if (sessionValid) {
      authToken.value = 'cookie'
      try {
        await loadTickets()
      } catch {
        toast.error(error.value || 'Error loading tickets.')
      }
    } else {
      authDialog.value = true
    }
  })

  watch(
    () => [currentTicket.value.title, currentTicket.value.description, currentTicket.value.status, username.value],
    () => {
      if (currentTicket.value.title || currentTicket.value.description || currentTicket.value.status || username.value) {
        submitted.value = false
      }
    },
  )

  const login = async () => {
    submitted.value = true
    validationErrors.value = {}
    if (!username.value || !secret.value) {
      return
    }
    try {
      await ticketStore.login(username.value, secret.value)
      authDialog.value = false
      toast.success('Authentication successful.')
      await loadTickets()
    } catch (err) {
      if (err instanceof AxiosError && err.response?.data) {
        const data = err.response.data as { errors?: ValidationErrors; message?: string }
        validationErrors.value = {
          ...data.errors,
          error: data.message,
        }
      } else {
        toast.error((err as Error).message || 'An unexpected error occurred.')
      }
    } finally {
      submitted.value = false
    }
  }

  const loadTickets = async () => {
    try {
      await ticketStore.fetchTickets()
    } catch {
      toast.error(error.value || 'Error loading tickets.')
    }
  }

  const filteredTickets = computed(() => {
    return tickets.value.filter(ticket =>
      ticket.title.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      ticket.description.toLowerCase().includes(searchQuery.value.toLowerCase()) ||
      ticket.status.toLowerCase().includes(searchQuery.value.toLowerCase())
    )
  })

  const onPage = async (event: DataTablePageEvent) => {
    const page = (event.page ?? 0) + 1
    try {
      await ticketStore.loadPage(page)
    } catch {
      toast.error(error.value || 'Error loading tickets.')
    }
  }

  const onSort = (event: DataTableSortEvent) => {
    sortField.value = event.sortField as string
    sortOrder.value = event.sortOrder as number
  }

  const handleLogout = async () => {
    try {
      await ticketStore.logout()
      toast.success('Logged out successfully.')
    } catch {
      toast.error('Logout failed.')
    }
  }

  const openNew = () => {
    isEditMode.value = false
    ticketStore.setCurrentTicket({ status: 'Open' })
    submitted.value = false
    ticketDialog.value = true
  }

  const hideDialog = () => {
    ticketDialog.value = false
    submitted.value = false
    ticketStore.setCurrentTicket(null)
    validationErrors.value = {}
  }

  const hideAuthDialog = () => {
    submitted.value = false
    validationErrors.value = {}
  }

  const saveTicket = async () => {
    submitted.value = true
    if (currentTicket.value?.title && currentTicket.value?.description && currentTicket.value?.status) {
      try {
        await ticketStore.saveTicket(currentTicket.value)
        toast.success(`Ticket ${currentTicket.value.id ? 'updated' : 'created'} successfully.`)
        ticketDialog.value = false
      } catch (err) {
        if (err instanceof AxiosError && err.response?.data?.errors) {
          validationErrors.value = err.response.data.errors
        } else {
          toast.error('An unexpected error occurred.')
        }
      } finally {
        submitted.value = false
      }
    }
  }

  const editTicket = (editTicketData: Ticket) => {
    isEditMode.value = true
    ticketStore.setCurrentTicket(editTicketData)
    validationErrors.value = {}
    ticketDialog.value = true
  }

  const confirmDeleteTicket = (deleteTicketData: Ticket) => {
    ticketStore.setCurrentTicket(deleteTicketData)
    deleteTicketDialog.value = true
  }

  const deleteTicket = async () => {
    submitted.value = true
    if (currentTicket.value?.id) {
      try {
        await ticketStore.deleteTicket(currentTicket.value.id)
        toast.success('Ticket deleted successfully.')
        deleteTicketDialog.value = false
      } catch (err) {
        toast.error((err as Error).message)
      } finally {
        submitted.value = false
      }
    }
  }

  const getStatusSeverity = (status: string) => {
    switch (status) {
      case 'Open':
        return 'success'
      case 'In Progress':
        return 'warning'
      case 'Closed':
        return 'danger'
      default:
        return 'info'
    }
  }
  </script>

  <style>
  .custom-button {
    background-color: rgb(100 188 130) !important;
    border-color: rgb(100 188 130) !important;
  }

  .custom-button:hover {
    background-color: rgb(80 168 110) !important;
    border-color: rgb(80 168 110) !important;
  }

  .p-dialog .p-dialog-header {
    border-bottom: 1px solid #e5e7eb;
  }

  .p-dialog .p-dialog-footer {
    border-top: 1px solid #e5e7eb;
    padding: 1rem;
  }
  </style>
