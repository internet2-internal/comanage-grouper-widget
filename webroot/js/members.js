/**
 * COmanage Registry GrouperLite Members Widget Component JavaScript - Dialog Box
 *
 * Portions licensed to the University Corporation for Advanced Internet
 * Development, Inc. ("UCAID") under one or more contributor license agreements.
 * See the NOTICE file distributed with this work for additional information
 * regarding copyright ownership.
 *
 * UCAID licenses this file to you under the Apache License, Version 2.0
 * (the "License"); you may not use this file except in compliance with the
 * License. You may obtain a copy of the License at:
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *
 * @link          https://www.internet2.edu/comanage COmanage Project
 * @package       registry
 * @since         COmanage Registry v4.1.1
 * @license       Apache License, Version 2.0 (http://www.apache.org/licenses/LICENSE-2.0)
 */

import Autocomplete from './autocomplete.js';
import Loader from './loader.js';


export default {
    props: {
        add: Boolean,
        remove: Boolean,
        default: false
    },
    inject: ['txt', 'api', 'other'],
    components: {
        Loader,
        Autocomplete
    },
    data () {
        return {
            group: null,
            loading: false,
            search: '',
            subscribers: [],
            disabled: [],
            error: null,
        };
    },
    computed: {
        canAdd() {
            if (!this.error) { return this.add; }
            if (this.error) {
                const hasAccess = this.error.status !== 403;
                return hasAccess && this.add;
            }
        }
    },
    methods: {
        show(group) {
            this.group = group;
            jQuery(this.$el).modal('show');
            this.loadGroupSubscribers(group);
        },
        async loadGroupSubscribers({ name }) {
            this.loading = true;
            this.error = null;
            const resp = await fetch(`${this.api.group}?groupname=${encodeURIComponent(name)}`, {
                headers: {
                    "Accept": "application/json",
                },
                method: "GET"
            });
            if (resp.ok) {
                this.subscribers = await resp.json();
            } else {
                generateFlash(
                  `${this.txt.getSubscriberError.replace('this', `"${name}"`)}`,
                  'error');
                let errorResponse = await resp.json();
                generateFlash(`${errorResponse.message}`, 'error');
                this.error = resp;
            }
            this.loading = false;

        },
        async removeSubscriber(group, subscriber) {
            const {name, displayExtension} = group;
            const {id, name: subName, label} = subscriber;
            this.loading = true;
            const resp = await fetch(`${this.api.remove}?group=${(name)}&userId=${id}`, {
                method: "DELETE",
                headers: {
                    "Accept": "application/json"
                }
            });
            if (resp.ok) {
                this.subscribers = [];
                await this.loadGroupSubscribers(this.group);
                generateFlash(`${label || subName} ${this.txt.removeSubscriberSuccess} ${(displayExtension)}`, 'success');
            } else {
                this.disabled = [ ...this.disabled, id ];
                generateFlash(this.txt.removeSubscriberError, 'error');
                let errorResponse = await resp.json();
                generateFlash(`${errorResponse.message}`, 'error');
            }

            this.loading = false;
        },
        async addSubscriber(user) {
            const { identifier: id, label } = user;
            this.loading = true;
            const { displayExtension, name } = this.group;
            const formData = new FormData();
            formData.append("userId", id);
            formData.append("group", name);
            const resp = await fetch(`${this.api.add}`, {
                method: "POST",
                headers: {
                    "Accept": "application/json",
                },
                body: formData
            });
            if (resp.ok) {
                await this.loadGroupSubscribers(this.group);
                generateFlash(`${label} ${this.txt.addSubscriberSuccess} ${(displayExtension)}`, 'success');
            } else {
                generateFlash(`${this.txt.addSubscriberError}`, 'error');
                let errorResponse = await resp.json();
                generateFlash(`${errorResponse.message}`, 'error');
            }

            this.loading = false;
        }
    },
    beforeMount() {
      jQuery(this.$el).modal();
    },
    template: /*html*/`
      <div 
        className="modal modal-members modal-primary" 
        id="cm-grouperlite-modal"
        tabIndex="-1" 
        role="dialog" 
        aria-labelledby="cm-grouperlite-modal-title" 
        aria-hidden="true">
        <div className="modal-dialog modal-dialog-centered" role="document">
          <div className="modal-content" v-if="group">
            <div className="modal-header">
              <h5 className="modal-title" id="cm-grouperlite-modal-title">
                  {{ this.txt.members }}: {{ group.displayExtension }}
              </h5>
              <button type="button" className="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div className="modal-body">
                <Loader :active="loading"/>
                <div v-if="!loading">
                    <div v-if="canAdd">
                        <div class="d-flex mb-4">
                            <form id="add-user-form" class="add-user-form w-100">
                                <label class="sr-only" for="addUser">{{ txt.search }}</label>
                                <autocomplete @callback="(item) => addSubscriber(item)"
                                             :forceDisable="loading || this.other.hasActAs"/>
                            </form>
                        </div>
                    </div>
                    <div v-if="error">
                        <span v-if="error.status === 403">{{ txt.noaccess }}</span>
                        <span v-else>{{ txt.empty }}</span>
                    </div>
                    <div v-else>
                        <table v-if="subscribers.length > 0" class="table table-striped">
                            <tbody id="sub-body">
                                <tr v-for="subscriber in subscribers">
                                    <td>
                                        {{ subscriber.name }}
                                    </td>
                                    <td :colspan="remove ? 1 : 2">
                                        {{ subscriber.id }}
                                    </td>
                                    <td v-if="remove">
                                        <button :disabled="disabled.indexOf(subscriber.id) > -1 || this.other.hasActAs"
                                                @click="removeSubscriber(group, subscriber)"
                                                class="btn btn-grouper btn-block btn-danger btn-sm m-1 text-nowrap member-del-btn">
                                            {{ txt.remove }}
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <span v-else>
                            {{ txt.empty }}
                        </span>
                    </div>
                </div>
            </div>
            <div className="modal-footer">
              <button type="button" className="btn btn-grouper btn-link" data-dismiss="modal">
                {{ this.txt.close }}
              </button>
            </div>
          </div>
        </div>
      </div>
      `
  }