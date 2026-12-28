import type { Type, Variant } from '@/constants/toast';

export type RedirectActionPayload = {
    url: string;
    label: string;
};

export type EventActionPayload = {
    event: string;
    params?: Record<string, unknown>;
};

export type CallbackActionPayload = {
    callback: unknown;
};

export type CustomActionPayload = Record<string, unknown>;

export type Action =
    | {
          type: (typeof Type)['REDIRECT'];
          payload: RedirectActionPayload;
          label?: string;
      }
    | {
          type: (typeof Type)['EVENT'];
          payload: EventActionPayload;
          label?: string;
      }
    | {
          type: (typeof Type)['CALLBACK'];
          payload: CallbackActionPayload;
          label?: string;
      }
    | {
          type: (typeof Type)['CUSTOM'];
          payload?: CustomActionPayload;
          label?: string;
      };

export type Toast = {
    title: string;
    message: string;
    variant: (typeof Variant)[keyof typeof Variant];
    actions?: Action[];
};
