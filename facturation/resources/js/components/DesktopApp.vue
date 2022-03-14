<template>
    <div>
        <h1 class="h3 mb-4">Bureau interactif de facturation</h1>

        <div v-if="message" class="alert alert-success alert-dismissible fade show" role="alert">
            {{ message }}
            <button type="button" class="btn-close" @click="message = null"></button>
        </div>

        <div v-if="error" class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ error }}
            <button type="button" class="btn-close" @click="error = null"></button>
        </div>

        <ul class="nav nav-tabs mb-3">
            <li class="nav-item" v-for="tabOption in tabs" :key="tabOption.key">
                <button class="nav-link" :class="{active: tab === tabOption.key}" @click="tab = tabOption.key">
                    {{ tabOption.label }}
                </button>
            </li>
        </ul>

        <div v-show="tab === 'clients'">
            <div class="card shadow-sm mb-3">
                <div class="card-header">Nouveau client</div>
                <div class="card-body">
                    <form class="row g-3" @submit.prevent="createClient">
                        <div class="col-md-3">
                            <label class="form-label">Identifiant</label>
                            <input type="text" class="form-control" v-model="forms.client.identifiant" required />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Nom</label>
                            <input type="text" class="form-control" v-model="forms.client.nom" required />
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" v-model="forms.client.email" />
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100" :disabled="loading.clients">Ajouter</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Clients</span>
                    <button class="btn btn-outline-secondary btn-sm" @click="fetchClients" :disabled="loading.clients">
                        Actualiser
                    </button>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Identifiant</th>
                                <th>Nom</th>
                                <th>Email</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="client in clients" :key="client.id">
                                <td>{{ client.identifiant }}</td>
                                <td>{{ client.nom }}</td>
                                <td>{{ client.email }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-danger" @click="deleteClient(client)" :disabled="loading.clients">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div v-show="tab === 'produits'">
            <div class="card shadow-sm mb-3">
                <div class="card-header">Nouveau produit</div>
                <div class="card-body">
                    <form class="row g-3" @submit.prevent="createProduit">
                        <div class="col-md-3">
                            <label class="form-label">Référence</label>
                            <input type="text" class="form-control" v-model="forms.produit.reference" required />
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Désignation</label>
                            <input type="text" class="form-control" v-model="forms.produit.designation" required />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Prix unitaire (€)</label>
                            <input type="number" step="0.01" min="0" class="form-control" v-model.number="forms.produit.prix_unitaire" required />
                        </div>
                        <div class="col-md-1 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100" :disabled="loading.produits">Ajouter</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Produits</span>
                    <button class="btn btn-outline-secondary btn-sm" @click="fetchProduits" :disabled="loading.produits">
                        Actualiser
                    </button>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Référence</th>
                                <th>Désignation</th>
                                <th class="text-end">Prix (€)</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="produit in produits" :key="produit.id">
                                <td>{{ produit.reference }}</td>
                                <td>{{ produit.designation }}</td>
                                <td class="text-end">{{ Number(produit.prix_unitaire).toFixed(2) }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-danger" @click="deleteProduit(produit)" :disabled="loading.produits">
                                        Supprimer
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div v-show="tab === 'factures'">
            <div class="card shadow-sm mb-3">
                <div class="card-header">Nouvelle facture rapide</div>
                <div class="card-body">
                    <form class="row g-3" @submit.prevent="createFacture">
                        <div class="col-md-3">
                            <label class="form-label">Numéro</label>
                            <input type="text" class="form-control" v-model="forms.facture.numero" required />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Client</label>
                            <select class="form-select" v-model="forms.facture.client_id" required>
                                <option value="" disabled>Choisir</option>
                                <option v-for="client in clients" :key="client.id" :value="client.id">
                                    {{ client.nom }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" v-model="forms.facture.date_emission" required />
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Statut</label>
                            <select class="form-select" v-model="forms.facture.etat">
                                <option value="draft">Brouillon</option>
                                <option value="sent">Envoyée</option>
                                <option value="paid">Payée</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Produit</label>
                            <select class="form-select" v-model="forms.facture.produit_reference" required>
                                <option value="" disabled>Choisir</option>
                                <option v-for="produit in produits" :key="produit.id" :value="produit.reference">
                                    {{ produit.reference }} - {{ produit.designation }}
                                </option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Désignation</label>
                            <input type="text" class="form-control" v-model="forms.facture.designation" />
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Quantité</label>
                            <input type="number" min="1" class="form-control" v-model.number="forms.facture.quantite" required />
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Prix (€)</label>
                            <input type="number" step="0.01" min="0" class="form-control" v-model.number="forms.facture.prix_unitaire" required />
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary" :disabled="loading.factures">Créer</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Factures</span>
                    <button class="btn btn-outline-secondary btn-sm" @click="fetchFactures" :disabled="loading.factures">Actualiser</button>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Numéro</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>Statut</th>
                                <th class="text-end">Total (€)</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="facture in factures" :key="facture.id">
                                <td>{{ facture.numero }}</td>
                                <td>{{ facture.client?.nom ?? '' }}</td>
                                <td>{{ facture.date_emission }}</td>
                                <td>
                                    <span class="badge" :class="statusClass(facture.etat)">
                                        {{ facture.etat_label ?? facture.etat }}
                                    </span>
                                </td>
                                <td class="text-end">{{ Number(facture.total_ht).toFixed(2) }}</td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-info me-1" @click="selectFacture(facture)">
                                        Détails
                                    </button>
                                    <button class="btn btn-sm btn-outline-success" @click="markAsPaid(facture)" :disabled="facture.etat === 'paid' || loading.factures">
                                        Marquer payée
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div v-if="selectedFacture" class="card shadow-sm mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Détails de {{ selectedFacture.numero }}</span>
                    <button class="btn btn-outline-secondary btn-sm" @click="selectedFacture = null">Fermer</button>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between" v-for="detail in selectedFacture.details" :key="detail.id">
                            <span>
                                <strong>{{ detail.produit_reference }}</strong> - {{ detail.designation }} (x{{ detail.quantite }})
                            </span>
                            <span>{{ Number(detail.total_ligne).toFixed(2) }} €</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        config: { type: Object, required: true },
    },
    data() {
        return {
            tab: 'clients',
            tabs: [
                { key: 'clients', label: 'Clients' },
                { key: 'produits', label: 'Produits' },
                { key: 'factures', label: 'Factures' },
            ],
            clients: [],
            produits: [],
            factures: [],
            selectedFacture: null,
            message: null,
            error: null,
            loading: {
                clients: false,
                produits: false,
                factures: false,
            },
            forms: {
                client: { identifiant: '', nom: '', email: '' },
                produit: { reference: '', designation: '', prix_unitaire: 0 },
                facture: {
                    numero: '',
                    client_id: '',
                    date_emission: new Date().toISOString().slice(0, 10),
                    etat: 'draft',
                    produit_reference: '',
                    designation: '',
                    quantite: 1,
                    prix_unitaire: 0,
                },
            },
        };
    },
    mounted() {
        this.fetchClients();
        this.fetchProduits();
        this.fetchFactures();
    },
    methods: {
        endpoint(pathKey) {
            return this.config.endpoints[pathKey];
        },
        async fetchClients() {
            this.loading.clients = true;
            try {
                const response = await window.axios.get(this.endpoint('clients'));
                this.clients = response.data.data ?? response.data;
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading.clients = false;
            }
        },
        async createClient() {
            this.loading.clients = true;
            try {
                const response = await window.axios.post(this.endpoint('clients'), this.forms.client);
                const client = response.data.data ?? response.data;
                this.clients.unshift(client);
                this.forms.client = { identifiant: '', nom: '', email: '' };
                this.message = 'Client créé.';
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading.clients = false;
            }
        },
        async deleteClient(client) {
            if (!confirm('Supprimer ce client ?')) return;
            this.loading.clients = true;
            try {
                await window.axios.delete(`${this.endpoint('clients')}/${client.identifiant}`);
                this.clients = this.clients.filter(c => c.identifiant !== client.identifiant);
                this.message = 'Client supprimé.';
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading.clients = false;
            }
        },
        async fetchProduits() {
            this.loading.produits = true;
            try {
                const response = await window.axios.get(this.endpoint('produits'));
                this.produits = response.data.data ?? response.data;
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading.produits = false;
            }
        },
        async createProduit() {
            this.loading.produits = true;
            try {
                const response = await window.axios.post(this.endpoint('produits'), this.forms.produit);
                const produit = response.data.data ?? response.data;
                this.produits.unshift(produit);
                this.forms.produit = { reference: '', designation: '', prix_unitaire: 0 };
                this.message = 'Produit créé.';
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading.produits = false;
            }
        },
        async deleteProduit(produit) {
            if (!confirm('Supprimer ce produit ?')) return;
            this.loading.produits = true;
            try {
                await window.axios.delete(`${this.endpoint('produits')}/${produit.reference}`);
                this.produits = this.produits.filter(p => p.reference !== produit.reference);
                this.message = 'Produit supprimé.';
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading.produits = false;
            }
        },
        async fetchFactures() {
            this.loading.factures = true;
            try {
                const response = await window.axios.get(this.endpoint('factures'));
                const payload = response.data.data ?? response.data;
                this.factures = payload.map(facture => ({
                    ...facture,
                    client: facture.client?.data ?? facture.client,
                    details: facture.details?.data ?? facture.details ?? [],
                }));
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading.factures = false;
            }
        },
        async createFacture() {
            this.loading.factures = true;
            try {
                const produit = this.produits.find(p => p.reference === this.forms.facture.produit_reference);
                const payload = {
                    numero: this.forms.facture.numero,
                    client_id: this.forms.facture.client_id,
                    date_emission: this.forms.facture.date_emission,
                    etat: this.forms.facture.etat,
                    details: [
                        {
                            produit_reference: this.forms.facture.produit_reference,
                            designation: this.forms.facture.designation || produit?.designation,
                            quantite: this.forms.facture.quantite,
                            prix_unitaire: this.forms.facture.prix_unitaire || produit?.prix_unitaire || 0,
                        },
                    ],
                };

                if (payload.etat === 'paid') {
                    payload.date_paiement = this.forms.facture.date_emission;
                }

                const response = await window.axios.post(this.endpoint('factures'), payload);
                const facture = response.data.data ?? response.data;
                this.factures.unshift({
                    ...facture,
                    client: facture.client?.data ?? facture.client,
                    details: facture.details?.data ?? facture.details ?? [],
                });
                this.forms.facture = {
                    numero: '',
                    client_id: '',
                    date_emission: new Date().toISOString().slice(0, 10),
                    etat: 'draft',
                    produit_reference: '',
                    designation: '',
                    quantite: 1,
                    prix_unitaire: 0,
                };
                this.message = 'Facture créée.';
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading.factures = false;
            }
        },
        async markAsPaid(facture) {
            if (facture.etat === 'paid') {
                return;
            }
            this.loading.factures = true;
            try {
                if (!facture.details || !facture.details.length) {
                    const url = this.endpoint('details').replace('__NUMERO__', facture.numero);
                    const response = await window.axios.get(url);
                    facture.details = response.data.data ?? response.data ?? [];
                }

                const payload = {
                    numero: facture.numero,
                    client_id: facture.client_id,
                    date_emission: facture.date_emission,
                    etat: 'paid',
                    date_paiement: new Date().toISOString().slice(0, 10),
                    details: (facture.details ?? []).map(detail => ({
                        produit_reference: detail.produit_reference,
                        designation: detail.designation,
                        quantite: detail.quantite,
                        prix_unitaire: detail.prix_unitaire,
                    })),
                };
                await window.axios.put(`${this.endpoint('factures')}/${facture.numero}`, payload);
                facture.etat = 'paid';
                facture.etat_label = 'Payée';
                this.message = 'Facture marquée comme payée.';
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading.factures = false;
            }
        },
        async selectFacture(facture) {
            this.loading.factures = true;
            try {
                const url = this.endpoint('details').replace('__NUMERO__', facture.numero);
                const response = await window.axios.get(url);
                facture.details = response.data.data ?? response.data;
                this.selectedFacture = facture;
            } catch (error) {
                this.handleError(error);
            } finally {
                this.loading.factures = false;
            }
        },
        statusClass(status) {
            switch (status) {
                case 'paid':
                    return 'bg-success';
                case 'sent':
                    return 'bg-info';
                default:
                    return 'bg-secondary';
            }
        },
        handleError(error) {
            if (error.response?.data?.message) {
                this.error = error.response.data.message;
            } else {
                this.error = 'Une erreur est survenue.';
            }
            console.error(error);
        },
    },
};
</script>

<style scoped>
.nav-link {
    cursor: pointer;
}
</style>

