'use client';

import { useActionState } from 'react';
import { login } from './actions';

export function LoginForm() {
  const [state, action, pending] = useActionState(login, {});
  return (
    <form action={action} className="cod admin-login">
      <p className="cod__title">Panel de pedidos</p>
      {state.error ? <p className="cod__error" role="alert">{state.error}</p> : null}
      <div className="field">
        <label htmlFor="key">Clave</label>
        <input id="key" name="key" type="password" autoComplete="current-password" required />
      </div>
      <button className="btn btn--primary btn--block" disabled={pending}>
        {pending ? 'Entrando…' : 'Entrar'}
      </button>
    </form>
  );
}
