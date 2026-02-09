<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Personne Controller
 *
 * @property \App\Model\Table\PersonneTable $Personne
 */
class PersonneController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Personne->find();
        $personne = $this->paginate($query);

        $this->set(compact('personne'));
    }

    /**
     * View method
     *
     * @param string|null $id Personne id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $personne = $this->Personne->get($id, contain: []);
        $this->set(compact('personne'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $personne = $this->Personne->newEmptyEntity();
        if ($this->request->is('post')) {
            $personne = $this->Personne->patchEntity($personne, $this->request->getData());
            if ($this->Personne->save($personne)) {
                $this->Flash->success(__('The personne has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The personne could not be saved. Please, try again.'));
        }
        $this->set(compact('personne'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Personne id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $personne = $this->Personne->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $personne = $this->Personne->patchEntity($personne, $this->request->getData());
            if ($this->Personne->save($personne)) {
                $this->Flash->success(__('The personne has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The personne could not be saved. Please, try again.'));
        }
        $this->set(compact('personne'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Personne id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $personne = $this->Personne->get($id);
        if ($this->Personne->delete($personne)) {
            $this->Flash->success(__('The personne has been deleted.'));
        } else {
            $this->Flash->error(__('The personne could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
