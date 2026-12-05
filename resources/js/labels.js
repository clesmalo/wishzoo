export const priorities = { nice: 'Estaría lindo', want: 'Sí lo quiero', love: '¡Me encantaría!' };
export const occasions = { christmas: 'Navidad', birthday: 'Cumpleaños', reyes: 'Reyes Magos', anytime: 'Cualquier ocasión' };

const mxn = new Intl.NumberFormat('es-MX', { style: 'currency', currency: 'MXN', currencyDisplay: 'code' });

export const price = cents => mxn.format(cents / 100);
