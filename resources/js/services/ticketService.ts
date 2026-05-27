import api from '@/api/config/axios.js'
import { API_ENDPOINTS } from '@/constants/apiEndpoints.js'

export interface Ticket {
  id?: number | string
  title: string
  description: string
  status: string
}

export interface PaginatedTickets {
  data: Ticket[]
  meta: {
    current_page: number
    last_page: number
    per_page: number
    total: number
  }
}

export class TicketService {
  async getAllTickets(page = 1, perPage = 100): Promise<PaginatedTickets> {
    const response = await api.get(API_ENDPOINTS.TICKET, {
      params: { page, per_page: perPage },
    })
    return {
      data: response.data.data,
      meta: response.data.meta,
    }
  }

  async createTicket(ticket: Omit<Ticket, 'id'>) {
    const response = await api.post(API_ENDPOINTS.TICKET, ticket)
    return response.data
  }

  async updateTicket(id: number | string, ticket: Partial<Ticket>) {
    const response = await api.put(`${API_ENDPOINTS.TICKET}/${id}`, ticket)
    return response.data
  }

  async deleteTicket(id: number | string) {
    const response = await api.delete(`${API_ENDPOINTS.TICKET}/${id}`)
    return response.data
  }
}

export const ticketService = new TicketService()
